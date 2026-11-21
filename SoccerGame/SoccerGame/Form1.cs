using System;
using System.Collections.Generic;
using System.Drawing;
using System.Drawing.Drawing2D;
using System.Windows.Forms;

namespace SoccerGame
{
    public partial class Form1 : Form
    {
        private readonly Timer gameTimer = new Timer();
        private readonly HashSet<Keys> keys = new HashSet<Keys>();

        private PointF player = new PointF(200, 300);
        private PointF opponent = new PointF(700, 300);
        private PointF ball = new PointF(450, 300);
        private PointF ballVelocity = PointF.Empty;

        private int playerScore = 0;
        private int opponentScore = 0;

        // Remaining match time. Initialized to 5 minutes.
        private TimeSpan timeRemaining = TimeSpan.FromMinutes(5);

        private const float PlayerSpeed = 4.0f;
        private const float BallRadius = 10f;
        private bool spaceWasDown = false;

        private RectangleF Field =>
            new RectangleF(40, 60, ClientSize.Width - 80,
                           ClientSize.Height - 100);

        public Form1()
        {
            InitializeComponent();

            Text = "My Soccer Game";
            ClientSize = new Size(900, 600);
            MinimumSize = new Size(700, 500);
            StartPosition = FormStartPosition.CenterScreen;
            KeyPreview = true;
            DoubleBuffered = true;

            KeyDown += (s, e) => keys.Add(e.KeyCode);
            KeyUp += (s, e) => keys.Remove(e.KeyCode);

            gameTimer.Interval = 16;
            gameTimer.Tick += (s, e) => UpdateGame();
            gameTimer.Start();

            // Ensure time starts at 5:00 when the form is created.
            timeRemaining = TimeSpan.FromMinutes(5);
        }

        private void UpdateGame()
        {
            RectangleF field = Field;

            // Decrease remaining time by the timer interval.
            timeRemaining -= TimeSpan.FromMilliseconds(gameTimer.Interval);

            if (timeRemaining <= TimeSpan.Zero)
            {
                // Time's up: stop the game and announce the winner.
                gameTimer.Stop();

                string result;
                if (playerScore > opponentScore)
                    result = $"Time's up! You win {playerScore} - {opponentScore}.\nPlay again?";
                else if (playerScore < opponentScore)
                    result = $"Time's up! CPU wins {opponentScore} - {playerScore}.\nPlay again?";
                else
                    result = $"Time's up! It's a tie {playerScore} - {opponentScore}.\nPlay again?";

                var resp = MessageBox.Show(result, "Match Over",
                    MessageBoxButtons.YesNo, MessageBoxIcon.Information);

                if (resp == DialogResult.Yes)
                {
                    playerScore = 0;
                    opponentScore = 0;
                    timeRemaining = TimeSpan.FromMinutes(5);
                    ResetPositions();
                    gameTimer.Start();
                }

                Invalidate();
                return;
            }

            // 1. Move the human player.
            float dx = 0f;
            float dy = 0f;

            if (keys.Contains(Keys.A) || keys.Contains(Keys.Left))
                dx -= 1f;
            if (keys.Contains(Keys.D) || keys.Contains(Keys.Right))
                dx += 1f;
            if (keys.Contains(Keys.W) || keys.Contains(Keys.Up))
                dy -= 1f;
            if (keys.Contains(Keys.S) || keys.Contains(Keys.Down))
                dy += 1f;

            float len = (float)Math.Sqrt(dx * dx + dy * dy);

            if (len > 0f)
            {
                player.X += dx / len * PlayerSpeed;
                player.Y += dy / len * PlayerSpeed;
            }

            player.X = Clamp(player.X, field.Left + 15f, field.Right - 15f);
            player.Y = Clamp(player.Y, field.Top + 15f, field.Bottom - 15f);

            // 2. CPU chases the ball every game tick.
            float cx = ball.X - opponent.X;
            float cy = ball.Y - opponent.Y;
            float cpuDistance = (float)Math.Sqrt(cx * cx + cy * cy);

            if (cpuDistance > 2f)
            {
                float cpuSpeed = 2.8f;

                opponent.X += cx / cpuDistance * cpuSpeed;
                opponent.Y += cy / cpuDistance * cpuSpeed;
            }

            opponent.X = Clamp(opponent.X,
                field.Left + 15f, field.Right - 15f);
            opponent.Y = Clamp(opponent.Y,
                field.Top + 15f, field.Bottom - 15f);

            // 3. Shoot toward the right goal.
            bool spaceDown = keys.Contains(Keys.Space);

            if (spaceDown && !spaceWasDown)
            {
                float sx = ball.X - player.X;
                float sy = ball.Y - player.Y;
                float distance = (float)Math.Sqrt(sx * sx + sy * sy);

                if (distance < 55f)
                {
                    float goalCenterY = field.Top + field.Height / 2f;

                    float aimX = field.Right + 40f - ball.X;
                    float aimY = goalCenterY - ball.Y;
                    float aimLength = (float)Math.Sqrt(
                        aimX * aimX + aimY * aimY);

                    if (aimLength > 0f)
                    {
                        ballVelocity = new PointF(
                            aimX / aimLength * 11f,
                            aimY / aimLength * 11f);
                    }
                }
            }

            spaceWasDown = spaceDown;

            // 4. Move the ball.
            ball.X += ballVelocity.X;
            ball.Y += ballVelocity.Y;

            ballVelocity = new PointF(
                ballVelocity.X * 0.99f,
                ballVelocity.Y * 0.99f);

            if (Math.Abs(ballVelocity.X) < 0.05f)
                ballVelocity.X = 0f;

            if (Math.Abs(ballVelocity.Y) < 0.05f)
                ballVelocity.Y = 0f;

            // 5. Determine the goal opening.
            float goalTop = field.Top + field.Height * 0.35f;
            float goalBottom = field.Top + field.Height * 0.65f;

            // Allow the ball radius when checking the goal opening.
            bool inGoalMouth =
                ball.Y >= goalTop - BallRadius &&
                ball.Y <= goalBottom + BallRadius;

            // 6. Score before applying any side-wall bounce.
            if (ball.X + BallRadius >= field.Right &&
                ballVelocity.X > 0f && inGoalMouth)
            {
                playerScore++;
                ResetPositions();
                Invalidate();
                return;
            }

            if (ball.X - BallRadius <= field.Left &&
                ballVelocity.X < 0f && inGoalMouth)
            {
                opponentScore++;
                ResetPositions();
                Invalidate();
                return;
            }

            // 7. Bounce off the top and bottom boundaries.
            if (ball.Y - BallRadius <= field.Top)
            {
                ball.Y = field.Top + BallRadius;
                ballVelocity.Y = Math.Abs(ballVelocity.Y);
            }
            else if (ball.Y + BallRadius >= field.Bottom)
            {
                ball.Y = field.Bottom - BallRadius;
                ballVelocity.Y = -Math.Abs(ballVelocity.Y);
            }

            // 8. Bounce off the goal line only outside the goal opening.
            if (ball.X - BallRadius < field.Left && !inGoalMouth)
            {
                ball.X = field.Left + BallRadius;
                ballVelocity.X = Math.Abs(ballVelocity.X);
            }
            else if (ball.X + BallRadius > field.Right && !inGoalMouth)
            {
                ball.X = field.Right - BallRadius;
                ballVelocity.X = -Math.Abs(ballVelocity.X);
            }

            // 9. Players can push the ball.
            PushBall(player);
            PushBall(opponent);

            Invalidate();
        }

        private void PushBallFromPlayer(PointF p)
        {
            float dx = ball.X - p.X;
            float dy = ball.Y - p.Y;
            float d = (float)Math.Sqrt(dx * dx + dy * dy);
            float minDistance = 25;

            if (d > 0 && d < minDistance)
            {
                float nx = dx / d;
                float ny = dy / d;

                ball = new PointF(
                    p.X + nx * minDistance,
                    p.Y + ny * minDistance);

                ballVelocity = new PointF(
                    ballVelocity.X + nx * 1.3f,
                    ballVelocity.Y + ny * 1.3f);
            }
        }

        // Compatibility wrapper: some code versions call PushBall(PointF).
        // Forward to the existing PushBallFromPlayer implementation.
        private void PushBall(PointF p)
        {
            PushBallFromPlayer(p);
        }

        private void ResetPositions()
        {
            player = new PointF(200, ClientSize.Height / 2f);
            opponent = new PointF(700, ClientSize.Height / 2f);
            ball = new PointF(ClientSize.Width / 2f,
                              ClientSize.Height / 2f);
            ballVelocity = PointF.Empty;
        }

        private float Clamp(float value, float min, float max)
        {
            return Math.Max(min, Math.Min(max, value));
        }

        protected override void OnPaint(PaintEventArgs e)
        {
            base.OnPaint(e);

            Graphics g = e.Graphics;
            g.SmoothingMode = SmoothingMode.AntiAlias;

            RectangleF field = Field;
            g.Clear(Color.DarkGreen);

            using (Brush grass = new SolidBrush(Color.ForestGreen))
                g.FillRectangle(grass, field);

            using (Pen line = new Pen(Color.White, 3))
            {
                g.DrawRectangle(line, field.X, field.Y,
                                field.Width, field.Height);

                g.DrawLine(line, field.Left + field.Width / 2,
                           field.Top, field.Left + field.Width / 2,
                           field.Bottom);

                g.DrawEllipse(line,
                    field.Left + field.Width / 2 - 65,
                    field.Top + field.Height / 2 - 65,
                    130, 130);

                g.DrawRectangle(line, field.Left,
                    field.Top + field.Height * 0.3f,
                    field.Width * 0.16f, field.Height * 0.4f);

                g.DrawRectangle(line,
                    field.Right - field.Width * 0.16f,
                    field.Top + field.Height * 0.3f,
                    field.Width * 0.16f, field.Height * 0.4f);

                float goalTop = field.Top + field.Height * 0.35f;
                float goalHeight = field.Height * 0.30f;

                g.DrawRectangle(line, field.Left - 18, goalTop,
                               18, goalHeight);
                g.DrawRectangle(line, field.Right, goalTop,
                               18, goalHeight);
            }

            DrawPlayer(g, player, Color.DodgerBlue, "YOU");
            DrawPlayer(g, opponent, Color.Crimson, "CPU");

            using (Brush ballBrush = new SolidBrush(Color.White))
            using (Pen ballPen = new Pen(Color.Black, 2))
            {
                g.FillEllipse(ballBrush,
                    ball.X - BallRadius, ball.Y - BallRadius,
                    BallRadius * 2, BallRadius * 2);

                g.DrawEllipse(ballPen,
                    ball.X - BallRadius, ball.Y - BallRadius,
                    BallRadius * 2, BallRadius * 2);
            }

            using (Font font = new Font("Arial", 20, FontStyle.Bold))
            using (Brush brush = new SolidBrush(Color.White))
            {
                string score = $"YOU  {playerScore}  -  " +
                               $"{opponentScore}  CPU";

                SizeF size = g.MeasureString(score, font);

                g.DrawString(score, font, brush,
                    (ClientSize.Width - size.Width) / 2, 12);
            }

            // Draw remaining time at top-right.
            using (Font timeFont = new Font("Arial", 16, FontStyle.Bold))
            using (Brush brush = new SolidBrush(Color.White))
            {
                string timeText = timeRemaining > TimeSpan.Zero
                    ? string.Format("{0:D2}:{1:D2}", timeRemaining.Minutes, timeRemaining.Seconds)
                    : "00:00";

                SizeF ts = g.MeasureString(timeText, timeFont);
                g.DrawString(timeText, timeFont, brush,
                    ClientSize.Width - ts.Width - 20, 12);
            }

            using (Font helpFont = new Font("Arial", 10))
            using (Brush brush = new SolidBrush(Color.White))
            {
                g.DrawString("Move: WASD / Arrow keys   Shoot: SPACE",
                    helpFont, brush, 45, ClientSize.Height - 27);
            }
        }

        private void DrawPlayer(Graphics g, PointF p,
                                Color color, string label)
        {
            using (Brush brush = new SolidBrush(color))
            using (Pen pen = new Pen(Color.White, 2))
            using (Font font = new Font("Arial", 8, FontStyle.Bold))
            using (Brush textBrush = new SolidBrush(Color.White))
            {
                g.FillEllipse(brush, p.X - 13, p.Y - 13, 26, 26);
                g.DrawEllipse(pen, p.X - 13, p.Y - 13, 26, 26);

                SizeF size = g.MeasureString(label, font);
                g.DrawString(label, font, textBrush,
                    p.X - size.Width / 2, p.Y + 16);
            }
        }

        protected override void OnFormClosed(FormClosedEventArgs e)
        {
            gameTimer.Stop();
            gameTimer.Dispose();
            base.OnFormClosed(e);
        }
    }
}

import javax.swing.*;
import java.awt.*;
import java.awt.event.*;

public class Tennis extends JPanel implements ActionListener {

    private final Timer timer = new Timer(16, this);

    private int playerY = 210;
    private int opponentY = 210;

    private double ballX = 400;
    private double ballY = 250;
    private double ballVX = 4;
    private double ballVY = 2;

    private int playerScore = 0;
    private int opponentScore = 0;

    private boolean up, down, hitting;
    private boolean gameOver = false;

    private static final int WIDTH = 800;
    private static final int HEIGHT = 500;
    private static final int PLAYER_X = 55;
    private static final int OPPONENT_X = 720;
    private static final int PLAYER_H = 90;
    private static final int PLAYER_W = 18;
    private static final int BALL_SIZE = 14;

    public Tennis() {
        setPreferredSize(new Dimension(WIDTH, HEIGHT));
        setFocusable(true);

        addKeyListener(new KeyAdapter() {
            @Override
            public void keyPressed(KeyEvent e) {
                switch (e.getKeyCode()) {
                    case KeyEvent.VK_W, KeyEvent.VK_UP -> up = true;
                    case KeyEvent.VK_S, KeyEvent.VK_DOWN -> down = true;
                    case KeyEvent.VK_SPACE -> hitting = true;
                    case KeyEvent.VK_R -> restart();
                }
            }

            @Override
            public void keyReleased(KeyEvent e) {
                switch (e.getKeyCode()) {
                    case KeyEvent.VK_W, KeyEvent.VK_UP -> up = false;
                    case KeyEvent.VK_S, KeyEvent.VK_DOWN -> down = false;
                    case KeyEvent.VK_SPACE -> hitting = false;
                }
            }
        });

        timer.start();
    }

    @Override
    public void actionPerformed(ActionEvent e) {
        if (gameOver) {
            repaint();
            return;
        }

        // Move the human player.
        if (up)
            playerY -= 6;
        if (down)
            playerY += 6;
        playerY = Math.max(45, Math.min(HEIGHT - 45, playerY));

        // Simple opponent AI: follow the ball.
        if (opponentY + PLAYER_H / 2 < ballY - 5) {
            opponentY += 4;
        } else if (opponentY + PLAYER_H / 2 > ballY + 5) {
            opponentY -= 4;
        }
        opponentY = Math.max(45, Math.min(HEIGHT - 45, opponentY));

        // Move the ball.
        ballX += ballVX;
        ballY += ballVY;

        // Bounce off the top and bottom of the court.
        if (ballY <= 35 || ballY >= HEIGHT - 35) {
            ballVY = -ballVY;
        }

        // Hit the ball with SPACE near your racket.
        if (hitting && ballVX < 0
                && ballX <= PLAYER_X + 65
                && ballX >= PLAYER_X - 10
                && Math.abs(ballY - (playerY + PLAYER_H / 2)) < 65) {
            ballVX = Math.abs(ballVX) + 0.5;
            ballVY = (ballY - (playerY + PLAYER_H / 2)) * 0.12;
        }

        // Opponent automatically returns the ball.
        if (ballVX > 0
                && ballX >= OPPONENT_X - 10
                && ballX <= OPPONENT_X + 25
                && Math.abs(ballY - (opponentY + PLAYER_H / 2)) < 55) {
            ballVX = -(Math.abs(ballVX) + 0.2);
            ballVY = (ballY - (opponentY + PLAYER_H / 2)) * 0.10;
        }

        // Ball passes a player: award a point.
        if (ballX < 0) {
            playerScore++;
            checkWinner();
            serve(1);
        } else if (ballX > WIDTH) {
            opponentScore++;
            checkWinner();
            serve(-1);
        }

        repaint();
    }

    private void serve(int direction) {
        ballX = WIDTH / 2.0;
        ballY = HEIGHT / 2.0;
        ballVX = 4 * direction;
        ballVY = Math.random() * 4 - 2;
    }

    private void checkWinner() {
        if (playerScore >= 5 || opponentScore >= 5) {
            gameOver = true;
            timer.stop();
        }
    }

    private void restart() {
        playerScore = 0;
        opponentScore = 0;
        playerY = 210;
        opponentY = 210;
        gameOver = false;
        serve(Math.random() < 0.5 ? 1 : -1);
        timer.start();
        requestFocusInWindow();
    }

    @Override
    protected void paintComponent(Graphics g) {
        super.paintComponent(g);
        Graphics2D g2 = (Graphics2D) g;

        // Green tennis court.
        g2.setColor(new Color(40, 135, 75));
        g2.fillRect(0, 0, WIDTH, HEIGHT);

        // Court lines.
        g2.setColor(Color.WHITE);
        g2.setStroke(new BasicStroke(3));
        g2.drawRect(25, 30, WIDTH - 50, HEIGHT - 60);
        g2.drawLine(WIDTH / 2, 30, WIDTH / 2, HEIGHT - 30);
        g2.drawLine(25, HEIGHT / 2, WIDTH - 25, HEIGHT / 2);

        // Net.
        g2.setColor(Color.LIGHT_GRAY);
        g2.setStroke(new BasicStroke(5));
        g2.drawLine(WIDTH / 2, 30, WIDTH / 2, HEIGHT - 30);

        // Player and opponent rackets.
        g2.setColor(new Color(70, 170, 255));
        g2.fillRoundRect(PLAYER_X, playerY, PLAYER_W, PLAYER_H, 12, 12);

        g2.setColor(new Color(255, 100, 100));
        g2.fillRoundRect(OPPONENT_X, opponentY, PLAYER_W, PLAYER_H, 12, 12);

        // Tennis ball.
        g2.setColor(Color.YELLOW);
        g2.fillOval((int) ballX, (int) ballY, BALL_SIZE, BALL_SIZE);

        // Scoreboard.
        g2.setColor(Color.WHITE);
        g2.setFont(new Font("Arial", Font.BOLD, 24));
        g2.drawString("YOU (BLUE): " + playerScore, 220, 25);
        g2.drawString("CPU (RED): " + opponentScore, 440, 25);

        g2.setFont(new Font("Arial", Font.PLAIN, 15));
        g2.drawString("W/S or arrows: Move     SPACE: Hit",
                240, HEIGHT - 8);

        if (gameOver) {
            String message = playerScore > opponentScore
                    ? "YOU WIN!"
                    : "CPU WINS!";
            g2.setFont(new Font("Arial", Font.BOLD, 42));
            FontMetrics fm = g2.getFontMetrics();
            g2.drawString(message,
                    (WIDTH - fm.stringWidth(message)) / 2,
                    HEIGHT / 2);

            g2.setFont(new Font("Arial", Font.BOLD, 20));
            g2.drawString("Press R to play again",
                    290, HEIGHT / 2 + 40);
        }
    }

    public static void main(String[] args) {
        SwingUtilities.invokeLater(() -> {
            JFrame frame = new JFrame("Java Tennis");
            Tennis game = new Tennis();

            frame.setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
            frame.setResizable(false);
            frame.add(game);
            frame.pack();
            frame.setLocationRelativeTo(null);
            frame.setVisible(true);

            game.requestFocusInWindow();
        });
    }
}

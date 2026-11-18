namespace CamelRace
{
    partial class Form1
    {
        /// <summary>
        /// Required designer variable.
        /// </summary>
        private System.ComponentModel.IContainer components = null;

        /// <summary>
        /// Clean up any resources being used.
        /// </summary>
        /// <param name="disposing">true if managed resources should be disposed; otherwise, false.</param>
        protected override void Dispose(bool disposing)
        {
            if (disposing && (components != null))
            {
                components.Dispose();
            }
            base.Dispose(disposing);
        }

        #region Windows Form Designer generated code

        /// <summary>
        /// Required method for Designer support - do not modify
        /// the contents of this method with the code editor.
        /// </summary>
        private void InitializeComponent()
        {
            this.components = new System.ComponentModel.Container();
            System.ComponentModel.ComponentResourceManager resources = new System.ComponentModel.ComponentResourceManager(typeof(Form1));
            this.pbxBackground = new System.Windows.Forms.PictureBox();
            this.pbxCamel = new System.Windows.Forms.PictureBox();
            this.pnl_finishLine = new System.Windows.Forms.Panel();
            this.btnStart = new System.Windows.Forms.Button();
            this.btnReset = new System.Windows.Forms.Button();
            this.timer1 = new System.Windows.Forms.Timer(this.components);
            this.lblTicks = new System.Windows.Forms.Label();
            this.pbxCamel2 = new System.Windows.Forms.PictureBox();
            this.lblTicks2 = new System.Windows.Forms.Label();
            ((System.ComponentModel.ISupportInitialize)(this.pbxBackground)).BeginInit();
            ((System.ComponentModel.ISupportInitialize)(this.pbxCamel)).BeginInit();
            ((System.ComponentModel.ISupportInitialize)(this.pbxCamel2)).BeginInit();
            this.SuspendLayout();
            // 
            // pbxBackground
            // 
            this.pbxBackground.Image = ((System.Drawing.Image)(resources.GetObject("pbxBackground.Image")));
            this.pbxBackground.Location = new System.Drawing.Point(0, 0);
            this.pbxBackground.Name = "pbxBackground";
            this.pbxBackground.Size = new System.Drawing.Size(800, 300);
            this.pbxBackground.TabIndex = 0;
            this.pbxBackground.TabStop = false;
            // 
            // pbxCamel
            // 
            this.pbxCamel.Image = ((System.Drawing.Image)(resources.GetObject("pbxCamel.Image")));
            this.pbxCamel.Location = new System.Drawing.Point(12, 118);
            this.pbxCamel.Name = "pbxCamel";
            this.pbxCamel.Size = new System.Drawing.Size(90, 86);
            this.pbxCamel.SizeMode = System.Windows.Forms.PictureBoxSizeMode.Zoom;
            this.pbxCamel.TabIndex = 1;
            this.pbxCamel.TabStop = false;
            // 
            // pnl_finishLine
            // 
            this.pnl_finishLine.BackColor = System.Drawing.Color.Red;
            this.pnl_finishLine.Location = new System.Drawing.Point(740, 170);
            this.pnl_finishLine.Name = "pnl_finishLine";
            this.pnl_finishLine.Size = new System.Drawing.Size(4, 130);
            this.pnl_finishLine.TabIndex = 2;
            // 
            // btnStart
            // 
            this.btnStart.Location = new System.Drawing.Point(10, 315);
            this.btnStart.Name = "btnStart";
            this.btnStart.Size = new System.Drawing.Size(75, 23);
            this.btnStart.TabIndex = 3;
            this.btnStart.Text = "Start";
            this.btnStart.UseVisualStyleBackColor = true;
            this.btnStart.Click += new System.EventHandler(this.btnStart_Click);
            // 
            // btnReset
            // 
            this.btnReset.Location = new System.Drawing.Point(92, 315);
            this.btnReset.Name = "btnReset";
            this.btnReset.Size = new System.Drawing.Size(75, 23);
            this.btnReset.TabIndex = 4;
            this.btnReset.Text = "Reset";
            this.btnReset.UseVisualStyleBackColor = true;
            this.btnReset.Click += new System.EventHandler(this.btnReset_Click);
            // 
            // timer1
            // 
            this.timer1.Interval = 30;
            this.timer1.Tick += new System.EventHandler(this.timer1_Tick);
            // 
            // lblTicks
            // 
            this.lblTicks.AutoSize = true;
            this.lblTicks.Location = new System.Drawing.Point(531, 318);
            this.lblTicks.Name = "lblTicks";
            this.lblTicks.Size = new System.Drawing.Size(60, 16);
            this.lblTicks.TabIndex = 5;
            this.lblTicks.Text = "Ticks: 12";
            this.lblTicks.Click += new System.EventHandler(this.lblTicks_Click);
            // 
            // pbxCamel2
            // 
            this.pbxCamel2.Image = ((System.Drawing.Image)(resources.GetObject("pbxCamel2.Image")));
            this.pbxCamel2.Location = new System.Drawing.Point(10, 215);
            this.pbxCamel2.Name = "pbxCamel2";
            this.pbxCamel2.Size = new System.Drawing.Size(90, 86);
            this.pbxCamel2.SizeMode = System.Windows.Forms.PictureBoxSizeMode.Zoom;
            this.pbxCamel2.TabIndex = 6;
            this.pbxCamel2.TabStop = false;
            // 
            // lblTicks2
            // 
            this.lblTicks2.AutoSize = true;
            this.lblTicks2.Location = new System.Drawing.Point(663, 318);
            this.lblTicks2.Name = "lblTicks2";
            this.lblTicks2.Size = new System.Drawing.Size(53, 16);
            this.lblTicks2.TabIndex = 7;
            this.lblTicks2.Text = "Ticks: 0";
            this.lblTicks2.Click += new System.EventHandler(this.lblTicks2_Click);
            // 
            // Form1
            // 
            this.AutoScaleDimensions = new System.Drawing.SizeF(8F, 16F);
            this.AutoScaleMode = System.Windows.Forms.AutoScaleMode.Font;
            this.ClientSize = new System.Drawing.Size(800, 350);
            this.Controls.Add(this.lblTicks2);
            this.Controls.Add(this.pbxCamel);
            this.Controls.Add(this.pbxCamel2);
            this.Controls.Add(this.lblTicks);
            this.Controls.Add(this.btnReset);
            this.Controls.Add(this.btnStart);
            this.Controls.Add(this.pnl_finishLine);
            this.Controls.Add(this.pbxBackground);
            this.DoubleBuffered = true;
            this.FormBorderStyle = System.Windows.Forms.FormBorderStyle.FixedSingle;
            this.MaximizeBox = false;
            this.Name = "Form1";
            this.Text = "Camel Race";
            this.Load += new System.EventHandler(this.Form1_Load);
            ((System.ComponentModel.ISupportInitialize)(this.pbxBackground)).EndInit();
            ((System.ComponentModel.ISupportInitialize)(this.pbxCamel)).EndInit();
            ((System.ComponentModel.ISupportInitialize)(this.pbxCamel2)).EndInit();
            this.ResumeLayout(false);
            this.PerformLayout();

        }

        #endregion

        private System.Windows.Forms.PictureBox pbxBackground;
        private System.Windows.Forms.PictureBox pbxCamel;
        private System.Windows.Forms.Panel pnl_finishLine;
        private System.Windows.Forms.Button btnStart;
        private System.Windows.Forms.Button btnReset;
        private System.Windows.Forms.Timer timer1;
        private System.Windows.Forms.Label lblTicks;
        private System.Windows.Forms.PictureBox pbxCamel2;
        private System.Windows.Forms.Label lblTicks2;
    }
}


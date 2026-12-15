namespace eindopdracht_de_kluis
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
            this.pbx_5euro = new System.Windows.Forms.PictureBox();
            this.pbx_kluis_dicht = new System.Windows.Forms.PictureBox();
            this.pbx_kluis_open = new System.Windows.Forms.PictureBox();
            this.pictureBox1 = new System.Windows.Forms.PictureBox();
            this.textBox1 = new System.Windows.Forms.TextBox();
            this.lbx_safekeyboard = new System.Windows.Forms.ListBox();
            this.timer1 = new System.Windows.Forms.Timer(this.components);
            this.btn_kraken = new System.Windows.Forms.Button();
            this.btn_reset = new System.Windows.Forms.Button();
            ((System.ComponentModel.ISupportInitialize)(this.pbx_5euro)).BeginInit();
            ((System.ComponentModel.ISupportInitialize)(this.pbx_kluis_dicht)).BeginInit();
            ((System.ComponentModel.ISupportInitialize)(this.pbx_kluis_open)).BeginInit();
            ((System.ComponentModel.ISupportInitialize)(this.pictureBox1)).BeginInit();
            this.SuspendLayout();
            // 
            // pbx_5euro
            // 
            this.pbx_5euro.BackColor = System.Drawing.Color.Transparent;
            this.pbx_5euro.Image = global::eindopdracht_de_kluis.Properties.Resources._5_euro;
            this.pbx_5euro.Location = new System.Drawing.Point(407, 208);
            this.pbx_5euro.Name = "pbx_5euro";
            this.pbx_5euro.Size = new System.Drawing.Size(61, 52);
            this.pbx_5euro.SizeMode = System.Windows.Forms.PictureBoxSizeMode.StretchImage;
            this.pbx_5euro.TabIndex = 3;
            this.pbx_5euro.TabStop = false;
            this.pbx_5euro.Click += new System.EventHandler(this.pbx_5euro_Click);
            // 
            // pbx_kluis_dicht
            // 
            this.pbx_kluis_dicht.BackColor = System.Drawing.Color.Transparent;
            this.pbx_kluis_dicht.Image = global::eindopdracht_de_kluis.Properties.Resources.kluis_closed;
            this.pbx_kluis_dicht.Location = new System.Drawing.Point(306, 115);
            this.pbx_kluis_dicht.Name = "pbx_kluis_dicht";
            this.pbx_kluis_dicht.Size = new System.Drawing.Size(230, 233);
            this.pbx_kluis_dicht.SizeMode = System.Windows.Forms.PictureBoxSizeMode.Zoom;
            this.pbx_kluis_dicht.TabIndex = 1;
            this.pbx_kluis_dicht.TabStop = false;
            this.pbx_kluis_dicht.Click += new System.EventHandler(this.pbx_kluis_dicht_Click);
            // 
            // pbx_kluis_open
            // 
            this.pbx_kluis_open.BackColor = System.Drawing.Color.Transparent;
            this.pbx_kluis_open.Image = global::eindopdracht_de_kluis.Properties.Resources.kluis_open;
            this.pbx_kluis_open.Location = new System.Drawing.Point(306, 115);
            this.pbx_kluis_open.Name = "pbx_kluis_open";
            this.pbx_kluis_open.Size = new System.Drawing.Size(230, 233);
            this.pbx_kluis_open.SizeMode = System.Windows.Forms.PictureBoxSizeMode.Zoom;
            this.pbx_kluis_open.TabIndex = 2;
            this.pbx_kluis_open.TabStop = false;
            // 
            // pictureBox1
            // 
            this.pictureBox1.Image = global::eindopdracht_de_kluis.Properties.Resources.de_kluis_achtergrond;
            this.pictureBox1.Location = new System.Drawing.Point(-3, -1);
            this.pictureBox1.Name = "pictureBox1";
            this.pictureBox1.Size = new System.Drawing.Size(802, 450);
            this.pictureBox1.SizeMode = System.Windows.Forms.PictureBoxSizeMode.StretchImage;
            this.pictureBox1.TabIndex = 0;
            this.pictureBox1.TabStop = false;
            this.pictureBox1.Click += new System.EventHandler(this.pictureBox1_Click);
            // 
            // textBox1
            // 
            this.textBox1.Location = new System.Drawing.Point(565, 284);
            this.textBox1.Name = "textBox1";
            this.textBox1.Size = new System.Drawing.Size(156, 22);
            this.textBox1.TabIndex = 4;
            this.textBox1.KeyDown += new System.Windows.Forms.KeyEventHandler(this.textBox1_KeyDown);
            this.textBox1.KeyPress += new System.Windows.Forms.KeyPressEventHandler(this.textBox1_KeyPress);
            // 
            // lbx_safekeyboard
            // 
            this.lbx_safekeyboard.BackColor = System.Drawing.Color.Gray;
            this.lbx_safekeyboard.Font = new System.Drawing.Font("Microsoft Sans Serif", 6F, System.Drawing.FontStyle.Regular, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.lbx_safekeyboard.ForeColor = System.Drawing.Color.Black;
            this.lbx_safekeyboard.FormattingEnabled = true;
            this.lbx_safekeyboard.Location = new System.Drawing.Point(555, 240);
            this.lbx_safekeyboard.Name = "lbx_safekeyboard";
            this.lbx_safekeyboard.Size = new System.Drawing.Size(177, 108);
            this.lbx_safekeyboard.TabIndex = 5;
            this.lbx_safekeyboard.DrawItem += new System.Windows.Forms.DrawItemEventHandler(this.lbx_safekeyboard_DrawItem);
            this.lbx_safekeyboard.SelectedIndexChanged += new System.EventHandler(this.lbx_safekeyboard_SelectedIndexChanged);
            // 
            // timer1
            // 
            this.timer1.Interval = 1000;
            this.timer1.Tick += new System.EventHandler(this.timer1_Tick);
            // 
            // btn_kraken
            // 
            this.btn_kraken.Location = new System.Drawing.Point(565, 312);
            this.btn_kraken.Name = "btn_kraken";
            this.btn_kraken.Size = new System.Drawing.Size(75, 23);
            this.btn_kraken.TabIndex = 7;
            this.btn_kraken.Text = "kraken";
            this.btn_kraken.UseVisualStyleBackColor = true;
            this.btn_kraken.Click += new System.EventHandler(this.btn_kraken_Click);
            // 
            // btn_reset
            // 
            this.btn_reset.Location = new System.Drawing.Point(646, 312);
            this.btn_reset.Name = "btn_reset";
            this.btn_reset.Size = new System.Drawing.Size(75, 23);
            this.btn_reset.TabIndex = 8;
            this.btn_reset.Text = "reset";
            this.btn_reset.UseVisualStyleBackColor = true;
            this.btn_reset.Click += new System.EventHandler(this.btn_reset_Click);
            // 
            // Form1
            // 
            this.AutoScaleDimensions = new System.Drawing.SizeF(8F, 16F);
            this.AutoScaleMode = System.Windows.Forms.AutoScaleMode.Font;
            this.ClientSize = new System.Drawing.Size(800, 450);
            this.Controls.Add(this.pbx_kluis_dicht);
            this.Controls.Add(this.btn_reset);
            this.Controls.Add(this.btn_kraken);
            this.Controls.Add(this.textBox1);
            this.Controls.Add(this.lbx_safekeyboard);
            this.Controls.Add(this.pbx_5euro);
            this.Controls.Add(this.pbx_kluis_open);
            this.Controls.Add(this.pictureBox1);
            this.Name = "Form1";
            this.Text = "Form1";
            ((System.ComponentModel.ISupportInitialize)(this.pbx_5euro)).EndInit();
            ((System.ComponentModel.ISupportInitialize)(this.pbx_kluis_dicht)).EndInit();
            ((System.ComponentModel.ISupportInitialize)(this.pbx_kluis_open)).EndInit();
            ((System.ComponentModel.ISupportInitialize)(this.pictureBox1)).EndInit();
            this.ResumeLayout(false);
            this.PerformLayout();

        }

        #endregion

        private System.Windows.Forms.PictureBox pictureBox1;
        private System.Windows.Forms.PictureBox pbx_kluis_dicht;
        private System.Windows.Forms.PictureBox pbx_kluis_open;
        private System.Windows.Forms.PictureBox pbx_5euro;
        private System.Windows.Forms.TextBox textBox1;
        private System.Windows.Forms.ListBox lbx_safekeyboard;
        private System.Windows.Forms.Timer timer1;
        private System.Windows.Forms.Button btn_kraken;
        private System.Windows.Forms.Button btn_reset;
    }
}


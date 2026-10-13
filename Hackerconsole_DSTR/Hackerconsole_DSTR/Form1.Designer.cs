namespace Hackerconsole_DSTR
{
    partial class frmHackerTool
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
            this.btnValidate = new System.Windows.Forms.Button();
            this.btnScan = new System.Windows.Forms.Button();
            this.cbxStartPort = new System.Windows.Forms.ComboBox();
            this.cbxEndPort = new System.Windows.Forms.ComboBox();
            this.lblStartPort = new System.Windows.Forms.Label();
            this.lblEndPort = new System.Windows.Forms.Label();
            this.lblAcces = new System.Windows.Forms.Label();
            this.lblEnterUserName = new System.Windows.Forms.Label();
            this.lblEnterAge = new System.Windows.Forms.Label();
            this.rtb_scanResult = new System.Windows.Forms.RichTextBox();
            this.tbxUserName = new System.Windows.Forms.TextBox();
            this.tbxUserAge = new System.Windows.Forms.TextBox();
            this.SuspendLayout();
            // 
            // btnValidate
            // 
            this.btnValidate.Location = new System.Drawing.Point(256, 55);
            this.btnValidate.Name = "btnValidate";
            this.btnValidate.Size = new System.Drawing.Size(75, 23);
            this.btnValidate.TabIndex = 0;
            this.btnValidate.Text = "Validate";
            this.btnValidate.UseVisualStyleBackColor = true;
            this.btnValidate.Click += new System.EventHandler(this.btnValidate_Click);
            // 
            // btnScan
            // 
            this.btnScan.Location = new System.Drawing.Point(256, 146);
            this.btnScan.Name = "btnScan";
            this.btnScan.Size = new System.Drawing.Size(75, 23);
            this.btnScan.TabIndex = 1;
            this.btnScan.Text = "Scan";
            this.btnScan.UseVisualStyleBackColor = true;
            this.btnScan.Click += new System.EventHandler(this.btnScan_Click);
            // 
            // cbxStartPort
            // 
            this.cbxStartPort.FormattingEnabled = true;
            this.cbxStartPort.Items.AddRange(new object[] {
            "1",
            "2",
            "3",
            "4",
            "5",
            "6",
            "7",
            "8",
            "9",
            "10"});
            this.cbxStartPort.Location = new System.Drawing.Point(138, 107);
            this.cbxStartPort.Name = "cbxStartPort";
            this.cbxStartPort.Size = new System.Drawing.Size(100, 24);
            this.cbxStartPort.TabIndex = 2;
            this.cbxStartPort.SelectedIndexChanged += new System.EventHandler(this.cbxStartPort_SelectedIndexChanged);
            // 
            // cbxEndPort
            // 
            this.cbxEndPort.FormattingEnabled = true;
            this.cbxEndPort.Items.AddRange(new object[] {
            "20",
            "21",
            "22",
            "23",
            "24",
            "25",
            "26",
            "27",
            "28",
            "29",
            "30"});
            this.cbxEndPort.Location = new System.Drawing.Point(138, 145);
            this.cbxEndPort.Name = "cbxEndPort";
            this.cbxEndPort.Size = new System.Drawing.Size(100, 24);
            this.cbxEndPort.TabIndex = 3;
            this.cbxEndPort.SelectedIndexChanged += new System.EventHandler(this.cbxEndport_SelectedIndexChanged);
            // 
            // lblStartPort
            // 
            this.lblStartPort.AutoSize = true;
            this.lblStartPort.Location = new System.Drawing.Point(9, 110);
            this.lblStartPort.Name = "lblStartPort";
            this.lblStartPort.Size = new System.Drawing.Size(61, 16);
            this.lblStartPort.TabIndex = 4;
            this.lblStartPort.Text = "Start Port";
            this.lblStartPort.Click += new System.EventHandler(this.lblStartPort_Click);
            // 
            // lblEndPort
            // 
            this.lblEndPort.AutoSize = true;
            this.lblEndPort.Location = new System.Drawing.Point(12, 144);
            this.lblEndPort.Name = "lblEndPort";
            this.lblEndPort.Size = new System.Drawing.Size(58, 16);
            this.lblEndPort.TabIndex = 5;
            this.lblEndPort.Text = "End Port";
            this.lblEndPort.Click += new System.EventHandler(this.lblEndPort_Click);
            // 
            // lblAcces
            // 
            this.lblAcces.AutoSize = true;
            this.lblAcces.Location = new System.Drawing.Point(260, 21);
            this.lblAcces.Name = "lblAcces";
            this.lblAcces.Size = new System.Drawing.Size(54, 16);
            this.lblAcces.TabIndex = 6;
            this.lblAcces.Text = "access:";
            this.lblAcces.Click += new System.EventHandler(this.lblAcces_Click);
            // 
            // lblEnterUserName
            // 
            this.lblEnterUserName.AutoSize = true;
            this.lblEnterUserName.Location = new System.Drawing.Point(12, 15);
            this.lblEnterUserName.Name = "lblEnterUserName";
            this.lblEnterUserName.Size = new System.Drawing.Size(110, 16);
            this.lblEnterUserName.TabIndex = 7;
            this.lblEnterUserName.Text = "Enter UserName:";
            this.lblEnterUserName.Click += new System.EventHandler(this.lblEnterUserName_Click);
            // 
            // lblEnterAge
            // 
            this.lblEnterAge.AutoSize = true;
            this.lblEnterAge.Location = new System.Drawing.Point(12, 55);
            this.lblEnterAge.Name = "lblEnterAge";
            this.lblEnterAge.Size = new System.Drawing.Size(69, 16);
            this.lblEnterAge.TabIndex = 8;
            this.lblEnterAge.Text = "Enter Age:";
            this.lblEnterAge.Click += new System.EventHandler(this.lblEnterAge_Click);
            // 
            // rtb_scanResult
            // 
            this.rtb_scanResult.Location = new System.Drawing.Point(15, 229);
            this.rtb_scanResult.Name = "rtb_scanResult";
            this.rtb_scanResult.Size = new System.Drawing.Size(300, 106);
            this.rtb_scanResult.TabIndex = 9;
            this.rtb_scanResult.Text = "";
            this.rtb_scanResult.TextChanged += new System.EventHandler(this.rtb_scanResult_TextChanged);
            // 
            // tbxUserName
            // 
            this.tbxUserName.Location = new System.Drawing.Point(138, 15);
            this.tbxUserName.Name = "tbxUserName";
            this.tbxUserName.Size = new System.Drawing.Size(100, 22);
            this.tbxUserName.TabIndex = 10;
            this.tbxUserName.TextChanged += new System.EventHandler(this.tbxUserName_TextChanged);
            // 
            // tbxUserAge
            // 
            this.tbxUserAge.Location = new System.Drawing.Point(138, 55);
            this.tbxUserAge.Name = "tbxUserAge";
            this.tbxUserAge.Size = new System.Drawing.Size(100, 22);
            this.tbxUserAge.TabIndex = 11;
            this.tbxUserAge.TextChanged += new System.EventHandler(this.tbxUserAge_TextChanged);
            // 
            // frmHackerTool
            // 
            this.AutoScaleDimensions = new System.Drawing.SizeF(8F, 16F);
            this.AutoScaleMode = System.Windows.Forms.AutoScaleMode.Font;
            this.ClientSize = new System.Drawing.Size(633, 462);
            this.Controls.Add(this.tbxUserAge);
            this.Controls.Add(this.tbxUserName);
            this.Controls.Add(this.rtb_scanResult);
            this.Controls.Add(this.lblEnterAge);
            this.Controls.Add(this.lblEnterUserName);
            this.Controls.Add(this.lblAcces);
            this.Controls.Add(this.lblEndPort);
            this.Controls.Add(this.lblStartPort);
            this.Controls.Add(this.cbxEndPort);
            this.Controls.Add(this.cbxStartPort);
            this.Controls.Add(this.btnScan);
            this.Controls.Add(this.btnValidate);
            this.Name = "frmHackerTool";
            this.Text = "frmHackerTool";
            this.Load += new System.EventHandler(this.frmHackerTool_Load);
            this.ResumeLayout(false);
            this.PerformLayout();

        }

        #endregion

        private System.Windows.Forms.Button btnValidate;
        private System.Windows.Forms.Button btnScan;
        private System.Windows.Forms.ComboBox cbxStartPort;
        private System.Windows.Forms.ComboBox cbxEndPort;
        private System.Windows.Forms.Label lblStartPort;
        private System.Windows.Forms.Label lblEndPort;
        private System.Windows.Forms.Label lblAcces;
        private System.Windows.Forms.Label lblEnterUserName;
        private System.Windows.Forms.Label lblEnterAge;
        private System.Windows.Forms.RichTextBox rtb_scanResult;
        private System.Windows.Forms.TextBox tbxUserName;
        private System.Windows.Forms.TextBox tbxUserAge;
    }
}


using System;
using System.Collections.Generic;
using System.ComponentModel;
using System.Data;
using System.Drawing;
using System.Linq;
using System.Text;
using System.Threading.Tasks;
using System.Windows.Forms;

namespace CamelRace
{
    public partial class Form1 : Form
    {
        Random random = new Random();
        int ticks = 0;

        public Form1()
        {
            InitializeComponent();
            pbxCamel.Parent = pbxBackground;
            pbxCamel.BackColor = Color.Transparent;
            pbxCamel2.Parent = pbxBackground;
            pbxCamel2.BackColor = Color.Transparent;
        }

        private void Form1_Load(object sender, EventArgs e)
        {

        }

        private void timer1_Tick(object sender, EventArgs e)
        {
            ticks++;
            int step = random.Next(1, 11);
            bool turbo1 = random.Next(1, 11) == 1;
            if (turbo1)
            {
                step = step * 2;
            }
            pbxCamel.Left += step;

            int step2 = random.Next(1, 11);
            bool turbo2 = random.Next(1, 11) == 1;
            if (turbo2)
            {
                step2 = step2 * 2;
            }
            pbxCamel2.Left += step2;

            lblTicks.Text = "Ticks: " + ticks + (turbo1 ? " TURBO!" : "");
            lblTicks2.Text = "Ticks: " + ticks + (turbo2 ? " TURBO!" : "");

            bool camel1Finished = pbxCamel.Right >= pnl_finishLine.Left;
            bool camel2Finished = pbxCamel2.Right >= pnl_finishLine.Left;
            if (camel1Finished || camel2Finished)
            {
                timer1.Stop();
                btnStart.Enabled = true;
                string result = camel1Finished && camel2Finished
                    ? "Tie! Both camels finished."
                    : camel1Finished ? "Camel 1 wins!" : "Camel 2 wins!";
                MessageBox.Show(result + " The camels needed " + ticks + " ticks!");
            }
        }

        private void btnStart_Click(object sender, EventArgs e)
        {
            timer1.Start();
            btnStart.Enabled = false;
        }

        private void btnReset_Click(object sender, EventArgs e)
        {
            timer1.Stop();
            pbxCamel.Left = 10;
            pbxCamel2.Left = 10;
            ticks = 0;
            lblTicks.Text = "Ticks: 0";
            lblTicks2.Text = "Ticks: 0";
            btnStart.Enabled = true;
        }

        private void lblTicks_Click(object sender, EventArgs e)
        {

        }

        private void lblTicks2_Click(object sender, EventArgs e)
        {

        }
    }
}

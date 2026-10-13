using System;
using System.Collections.Generic;
using System.ComponentModel;
using System.Data;
using System.Drawing;
using System.Linq;
using System.Text;
using System.Threading.Tasks;
using System.Windows.Forms;

namespace Hackerconsole_DSTR
{
    public partial class frmHackerTool : Form
    {
        // Class-level variable to store the access level granted to the user
        // 0 = None, 1 = Denied/Limited, 2 = Limited, 3 = Full Access
        private int accessLevel = 0;
        public frmHackerTool()
        {
            InitializeComponent();
        }

        private void cbxEndport_SelectedIndexChanged(object sender, EventArgs e)
        {

        }

        private void lblStartPort_Click(object sender, EventArgs e)
        {

        }

        private void lblEnterAge_Click(object sender, EventArgs e)
        {

        }
        // Perform port scanning if user has sufficient permissions
        private void btnScan_Click(object sender, EventArgs e)
        {
            // Clear previous scan output
            rtb_scanResult.Clear();

            // Check if user has executed validation and holds permission
            if (accessLevel < 2)
            {
                rtb_scanResult.AppendText("PERMISSION DENIED: You must validate age with sufficient access before scanning.\n");
                return;
            }

            // Retrieve start and end port selections from ComboBoxes
            string startPortText = cbxStartPort.Text;
            string endPortText = cbxEndPort.Text;

            // Validate ports into numerical values
            bool validStart = int.TryParse(startPortText, out int startPort);
            bool validEnd = int.TryParse(endPortText, out int endPort);

            if (!validStart || !validEnd)
            {
                rtb_scanResult.AppendText("Error: Select or enter valid numeric port values.\n");
                return;
            }

            if (startPort < 1 || startPort > 65535 || endPort < 1 || endPort > 65535)
            {
                rtb_scanResult.AppendText("Error: Ports must be in the range 1-65535.\n");
                return;
            }

            if (startPort > endPort)
            {
                rtb_scanResult.AppendText("Error: Start port must be less than or equal to end port.\n");
                return;
            }

            // Execute scan logic converted from Console loop output
            rtb_scanResult.AppendText("=== SECURITY PORT SCAN ===\n");
            rtb_scanResult.AppendText($"Start Port: {startPort}\n");
            rtb_scanResult.AppendText($"End Port:   {endPort}\n\n");

            for (int port = startPort; port <= endPort; port++)
            {
                rtb_scanResult.AppendText($"Scanning port {port}...\n");
            }

            rtb_scanResult.AppendText("\nScan complete.\n");

        }

        private void lblAcces_Click(object sender, EventArgs e)
        {

        }
        // Validate user credentials and determine access level
        private void btnValidate_Click(object sender, EventArgs e)
        {
            // I have copy and reuse the Console app in the Windows Forms.
            string userName = tbxUserName.Text;
            string userAge = tbxUserAge.Text;

            lblAcces.Text = "Hello " + userName + "!\n"; //Display the user's name (\n is a new line character)
            

            // Validate age input
            bool isValid = int.TryParse(userAge, out int age);
            if (isValid)
            {
                lblAcces.Text += " Your Age is " + userAge + " years ";

                // Determine access tier and permission level based on Console App logic
                if (age >= 18)
                {
                    lblAcces.Text += "and you have FULL ACCESS.";
                    accessLevel = 3;
                }
                else if (age >= 16)
                {
                    lblAcces.Text += "and you have LIMITED ACCESS.";
                    accessLevel = 2;
                }
                else
                {
                    lblAcces.Text += "and ACCESS IS DENIED (underage).";
                    accessLevel = 1;
                }
            }
            else
            {
                lblAcces.Text += "and your age is not valid.";
                accessLevel = 0; 
            }
        }

        private void cbxStartPort_SelectedIndexChanged(object sender, EventArgs e)
        {
           
        }

        private void tbxUserName_TextChanged(object sender, EventArgs e)
        {

        }

        private void tbxUserAge_TextChanged(object sender, EventArgs e)
        {

        }

        private void lblEnterUserName_Click(object sender, EventArgs e)
        {

        }

        private void lblEndPort_Click(object sender, EventArgs e)
        {

        }

        private void rtb_scanResult_TextChanged(object sender, EventArgs e)
        {

        }

        private void frmHackerTool_Load(object sender, EventArgs e)
        {

        }
    }
}

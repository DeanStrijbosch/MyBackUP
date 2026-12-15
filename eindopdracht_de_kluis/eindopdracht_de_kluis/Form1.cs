using System;
using System.Collections.Generic;
using System.ComponentModel;
using System.Data;
using System.Drawing;
using System.Linq;
using System.Text;
using System.Threading.Tasks;
using System.Windows.Forms;

namespace eindopdracht_de_kluis
{
    public partial class Form1 : Form
    {
        private const string JuisteCode = "4729";
        private const int SpeeltijdInSeconden = 10 * 60;
        private int resterendeSeconden;
        private bool spelBeeindigd;
        private bool laatsteCodeWasFout;

        public Form1()
        {
            InitializeComponent();
            // De resetknop blijft uitgeschakeld totdat de juiste code is gekraakt.
            btn_reset.Enabled = false;

            resterendeSeconden = SpeeltijdInSeconden;
            pbx_kluis_dicht.BackColor = Color.Transparent;
            pbx_kluis_open.BackColor = Color.Transparent;
            pbx_5euro.BackColor = Color.Transparent;

            pictureBox1.Controls.Add(pbx_kluis_dicht);
            pictureBox1.Controls.Add(pbx_kluis_open);
            pbx_kluis_open.Controls.Add(pbx_5euro);
            pbx_kluis_dicht.Location = new Point(pbx_kluis_dicht.Left - pictureBox1.Left, pbx_kluis_dicht.Top - pictureBox1.Top);
            pbx_kluis_open.Location = new Point(pbx_kluis_open.Left - pictureBox1.Left, pbx_kluis_open.Top - pictureBox1.Top);
            pbx_5euro.Location = new Point(80, 80);
            pbx_kluis_dicht.BringToFront();
            pbx_kluis_open.BringToFront();
            pbx_5euro.BringToFront();

            pbx_kluis_open.Visible = false;
            pbx_5euro.Visible = false;
            textBox1.MaxLength = JuisteCode.Length;
            textBox1.UseSystemPasswordChar = true;

            pictureBox1.SendToBack();
            ToonStartscherm();
            timer1.Start();
        }

        private void ToonStartscherm()
        {
            lbx_safekeyboard.BackColor = Color.Gray;
            lbx_safekeyboard.ForeColor = Color.Black;
            ToonTijd();
            textBox1.Focus();
        }

        // Toont de actuele instructie en de resterende tijd in de ListBox.
        private void ToonTijd()
        {
            lbx_safekeyboard.Items.Clear();
            lbx_safekeyboard.Items.Add(laatsteCodeWasFout ? "FOUTE CODE" : "Voer snel de code in!");
            lbx_safekeyboard.Items.Add("Resterende tijd: " + TijdAlsTekst());
        }

        // Zet het aantal seconden om naar minuten en seconden, bijvoorbeeld 09:35.
        private string TijdAlsTekst()
        {
            return string.Format("{0:00}:{1:00}", resterendeSeconden / 60, resterendeSeconden % 60);
        }

        // Controleert de ingevoerde code wanneer de knop Kraken wordt gebruikt.
        private void ControleerCode()
        {
            // Na succes of tijdoverschrijding mag de code niet opnieuw worden gecontroleerd.
            if (spelBeeindigd)
            {
                return;
            }

            // Een geldige eindcode moet precies vier cijfers bevatten.
            if (textBox1.Text.Length != JuisteCode.Length)
            {
                lbx_safekeyboard.Items.Clear();
                lbx_safekeyboard.Items.Add("Vul eerst 4 cijfers in.");
                lbx_safekeyboard.Items.Add("Klik daarna op Kraken.");
                return;
            }

            // Vergelijk de ingevoerde code met de juiste eindcode.
            if (textBox1.Text == JuisteCode)
            {
                Geslaagd();
            }
            else
            {
                // Een foute code krijgt een rode melding en de leerlingen mogen opnieuw proberen.
                lbx_safekeyboard.BackColor = Color.Red;
                lbx_safekeyboard.ForeColor = Color.White;
                lbx_safekeyboard.Items.Clear();
                lbx_safekeyboard.Items.Add("FOUTE CODE");
                laatsteCodeWasFout = true;
                lbx_safekeyboard.Items.Add("Probeer opnieuw.");
                lbx_safekeyboard.Items.Add("Resterende tijd: " + TijdAlsTekst());
                textBox1.Clear();
                textBox1.Focus();
            }
        }

        // Wordt uitgevoerd zodra de leerlingen de juiste code hebben ingevoerd.
        private void Geslaagd()
        {
            // Stop de timer en markeer de missie als geslaagd.
            spelBeeindigd = true;
            timer1.Stop();

            // Geef de ListBox een groene succesweergave.
            lbx_safekeyboard.BackColor = Color.Green;
            lbx_safekeyboard.ForeColor = Color.White;
            lbx_safekeyboard.Items.Clear();
            lbx_safekeyboard.Items.Add("MISSIE GESLAAGD");
            lbx_safekeyboard.Items.Add("Code gekraakt! De kluis is open.");
            lbx_safekeyboard.Items.Add("Jullie hebben gewonnen!");
            // Verwissel de gesloten kluis voor de geopende kluis en toon het biljet.
            pbx_kluis_dicht.Visible = false;
            pbx_kluis_open.Visible = true;
            pbx_5euro.Visible = true;
            pbx_5euro.BringToFront();
            textBox1.Enabled = false;
            // Pas na succes mag de gebruiker opnieuw beginnen.
            btn_reset.Enabled = true;
            laatsteCodeWasFout = false;
        }

        // Wordt uitgevoerd wanneer de tien minuten voorbij zijn.
        private void TijdVoorbij()
        {
            // Stop de timer en beëindig de missie zonder succes.
            spelBeeindigd = true;
            timer1.Stop();

            // Geef de ListBox een rode melding voor de mislukte missie.
            lbx_safekeyboard.BackColor = Color.Red;
            lbx_safekeyboard.ForeColor = Color.White;
            lbx_safekeyboard.Items.Clear();
            lbx_safekeyboard.Items.Add("TIJD OM - MISSIE NIET GESLAAGD");
            lbx_safekeyboard.Items.Add("De escape room is voorbij.");
            textBox1.Enabled = false;
            // Na een timeout blijft reset geblokkeerd, omdat de code niet juist was.
            btn_reset.Enabled = false;
        }

        // Deze methode wordt iedere seconde door timer1 uitgevoerd.
        private void timer1_Tick(object sender, EventArgs e)
        {
            if (resterendeSeconden > 0)
            {
                // Trek iedere seconde één seconde van de resterende tijd af.
                resterendeSeconden--;
                if (resterendeSeconden == 0)
                {
                    TijdVoorbij();
                }
                else
                {
                    ToonTijd();
                }
            }
        }

        // Laat in het codeveld alleen cijfers en besturingstoetsen toe.
        private void textBox1_KeyPress(object sender, KeyPressEventArgs e)
        {
            if (!char.IsControl(e.KeyChar) && !char.IsDigit(e.KeyChar))
            {
                e.Handled = true;
            }
        }

        // De Kraken-knop start de controle van de ingevoerde code.
        private void btn_kraken_Click(object sender, EventArgs e)
        {
            ControleerCode();
        }

        // Enter controleert de code niet; de leerling moet op Kraken klikken.
        private void textBox1_KeyDown(object sender, KeyEventArgs e)
        {
            if (e.KeyCode == Keys.Enter)
            {
                e.SuppressKeyPress = true;
                lbx_safekeyboard.Items.Clear();
                lbx_safekeyboard.Items.Add("Klik op Kraken om te controleren.");
            }
        }

        // Reset start een nieuwe poging nadat de juiste code is gekraakt.
        private void btn_reset_Click(object sender, EventArgs e)
        {
            // Stop eerst de oude timer voordat de speeltijd opnieuw begint.
            timer1.Stop();

            // Zet alle spelvariabelen terug naar de beginsituatie.
            resterendeSeconden = SpeeltijdInSeconden;
            spelBeeindigd = false;
            laatsteCodeWasFout = false;
            // Na reset wordt de knop opnieuw geblokkeerd tot de code goed is.
            btn_reset.Enabled = false;
            textBox1.Enabled = true;
            textBox1.Clear();
            // Toon opnieuw de gesloten kluis zonder het €5-biljet.
            pbx_kluis_dicht.Visible = true;
            pbx_kluis_open.Visible = false;
            pbx_5euro.Visible = false;
            // Herstel de neutrale ListBox-kleur en start de timer opnieuw.
            lbx_safekeyboard.BackColor = Color.Gray;
            lbx_safekeyboard.ForeColor = Color.Black;
            ToonTijd();
            timer1.Start();
            textBox1.Focus();
        }

        // Tekent de ListBox-tekst kleiner en gecentreerd.
        private void lbx_safekeyboard_DrawItem(object sender, DrawItemEventArgs e)
        {
            if (e.Index < 0)
            {
                return;
            }

            e.DrawBackground();
            TextRenderer.DrawText(
                e.Graphics,
                lbx_safekeyboard.Items[e.Index].ToString(),
                lbx_safekeyboard.Font,
                e.Bounds,
                lbx_safekeyboard.ForeColor,
                TextFormatFlags.HorizontalCenter |
                TextFormatFlags.VerticalCenter |
                TextFormatFlags.NoPrefix |
                TextFormatFlags.EndEllipsis);
            e.DrawFocusRectangle();
        }

        private void pictureBox1_Click(object sender, EventArgs e)
        {

        }

        private void pbx_kluis_dicht_Click(object sender, EventArgs e)
        {

        }

        private void pbx_5euro_Click(object sender, EventArgs e)
        {

        }

        private void lbx_safekeyboard_SelectedIndexChanged(object sender, EventArgs e)
        {

        }
    }
}

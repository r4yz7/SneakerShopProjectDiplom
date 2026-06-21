using MySql.Data.MySqlClient;
using System;
using System.Collections.Generic;
using System.ComponentModel;
using System.Data;
using System.Drawing;
using System.Linq;
using System.Text;
using System.Threading.Tasks;
using System.Windows.Forms;
using System.Windows.Forms.VisualStyles;

namespace SneakerShopAdminPanel
{
    public partial class Form1 : Form
    {
        private string connectionString = "server=localhost;port=3307;database=SneakerStore;uid=root;password=;";
        public Form1()
        {
            InitializeComponent();
        }

        private void btnLogin_Click(object sender, EventArgs e)
        {
           
            
            string email = txtEmail.Text.Trim();
            string password = txtPassword.Text;
            if (string.IsNullOrEmpty(email) || string.IsNullOrEmpty(password))
            {
                MessageBox.Show("Будь ласка, заповніть всі поля");
                return;
            }
            else
            {
                if (AuthentigicateAdmin(email, password))
                {
                    MessageBox.Show("Успішна авторизація!", "Успіх!", MessageBoxButtons.OK, MessageBoxIcon.Information);
                    this.Hide();
                    MainForm mainForm = new MainForm(email);
                    mainForm.Show();

                }
                else
                {
                    MessageBox.Show("Невірний email або пароль", "Помилка авторизації", MessageBoxButtons.OK, MessageBoxIcon.Error);
                }
            }
        }

        private bool AuthentigicateAdmin(string email, string password)
        {
            try
            {
                using (MySqlConnection conn = new MySqlConnection(connectionString))
                {
                    conn.Open();

                    string query = "SELECT role FROM users WHERE email=@Email AND password_hash=SHA2(@Password,256)";
                    using (MySqlCommand cmd = new MySqlCommand(query, conn))
                    {
                        cmd.Parameters.AddWithValue("@Email", email);
                        cmd.Parameters.AddWithValue("@Password", password);

                        object result = cmd.ExecuteScalar();
                        if (result != null && result.ToString() == "admin")
                        {
                            return true;
                        }
                    }
                }
            }
            catch (Exception ex)
            {
                MessageBox.Show("Помилка при підключенні до бази даних: " + ex.Message, "Помилка", MessageBoxButtons.OK, MessageBoxIcon.Error);
            }
            return false;
        }
    }
}

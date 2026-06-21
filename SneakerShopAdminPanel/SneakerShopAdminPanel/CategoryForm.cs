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
using System.Xml.Linq;

namespace SneakerShopAdminPanel
{
    public partial class CategoryForm : Form
    {
        private string connectionString = "server=localhost;port=3307;database=SneakerStore;uid=root;password=;";
        private int editCategoryId = -1;

        public CategoryForm()
        {
            InitializeComponent();
            this.Text = "Додавання категорії";
        }

        public CategoryForm(int categoryId)
        {
            InitializeComponent();
            editCategoryId = categoryId;
            this.Text = "Редагування категорії";
        }

        private void LoadCategoryData()
        {
            try
            {
                using (MySqlConnection conn = new MySqlConnection(connectionString))
                {
                    conn.Open();
                    string query = "SELECT name FROM categories WHERE id = @id";
                    using (MySqlCommand cmd = new MySqlCommand(query, conn))
                    {
                        cmd.Parameters.AddWithValue("@id", editCategoryId);
                        object result = cmd.ExecuteScalar();
                        if (result != null)
                        {
                            txtName.Text = result.ToString();
                        }
                    }

                }
            }
            catch (Exception ex)
            {
                MessageBox.Show($"Помилка при завантаженні категорії: {ex.Message}", "Помилка", MessageBoxButtons.OK, MessageBoxIcon.Error);
            }
        }

        private void CategoryForm_Load(object sender, EventArgs e)
        {
            if (editCategoryId != -1)
            {
                LoadCategoryData();
            }
        }

        private void btnSave_Click(object sender, EventArgs e)
        {
            if (string.IsNullOrWhiteSpace(txtName.Text))
            {
                MessageBox.Show("Будь ласка, введіть назву категорії.", "Помилка", MessageBoxButtons.OK, MessageBoxIcon.Warning);
                return;
            }

            try
            {
                using (MySqlConnection conn = new MySqlConnection(connectionString))
                {
                    conn.Open();
                    string query = editCategoryId == -1
                        ? "INSERT INTO categories (name) VALUES (@name)"
                        : "UPDATE categories SET name = @name WHERE id = @id";
                    using (MySqlCommand cmd = new MySqlCommand(query, conn))
                    {
                        cmd.Parameters.AddWithValue("@name", txtName.Text.Trim());

                        if (editCategoryId > -1)
                        {
                            cmd.Parameters.AddWithValue("@id", editCategoryId);
                        }
                        cmd.ExecuteNonQuery();
                    }
                }

                string message = editCategoryId == -1 ? "Категорія успішно додана!" : "Категорія успішно оновлена!";
                MessageBox.Show(message, "Успіх", MessageBoxButtons.OK, MessageBoxIcon.Information);
                this.DialogResult = DialogResult.OK;
                this.Close();
            }
            catch (Exception ex)
            {
                MessageBox.Show($"Помилка при збереженні категорії: {ex.Message}", "Помилка", MessageBoxButtons.OK, MessageBoxIcon.Error);
            }
        }

        private void button1_Click(object sender, EventArgs e)
        {

        }
    }
}

using MySql.Data.MySqlClient;
using System;
using System.Collections;
using System.Collections.Generic;
using System.ComponentModel;
using System.Data;
using System.Drawing;
using System.Linq;
using System.Text;
using System.Threading.Tasks;
using System.Windows.Forms;

namespace SneakerShopAdminPanel
{
    public partial class MainForm : Form
    {
        public string currentAdminEmail;
        private string connectionString = "server=localhost;port=3307;database=SneakerStore;uid=root;password=;";
        private string currentTable = "";

        public MainForm()
        {
            InitializeComponent();
        }
        public MainForm(string email)
        {
            InitializeComponent();
            currentAdminEmail = email;
            toolStripStatusLabel1.Text = $"Вітаємо, {currentAdminEmail}!";
        }

        private void ExecuteLoad(string query)
        {
            try
            {
                using (MySqlConnection conn = new MySqlConnection(connectionString))
                {
                    conn.Open();
                    MySqlDataAdapter adapter = new MySqlDataAdapter(query, conn);
                    DataTable dt = new DataTable();
                    adapter.Fill(dt);
                    dataGridViewMain.DataSource = dt;
                }
            }
            catch (Exception ex)
            {
                MessageBox.Show("Помилка при завантаженні: " + ex.Message);
            }
        }

        private void MainForm_Load(object sender, EventArgs e)
        {
            StyleDataGrid();
            InitializeStatusComboBox();
        }

        private void menuCategories_Click(object sender, EventArgs e)
        {
            currentTable = "categories";
            string query = "SELECT * from categories";
            ExecuteLoad(query);
            btnToggleRole.Visible = false;
            cmdOrderStatus.Visible = false;
            btnUpdateStatus.Visible = false;
            btnOrderDetails.Visible = false;

        }

        private void menuProducts_Click(object sender, EventArgs e)
        {
            currentTable = "products";
            string query = @"
        SELECT p.id, p.model_name, c.name AS 'Категорія', p.sku, p.price, p.currency, p.is_active 
        FROM products p
        JOIN categories c ON p.category_id = c.id";
            ExecuteLoad(query);
            btnToggleRole.Visible = false;
            cmdOrderStatus.Visible = false;
            btnUpdateStatus.Visible = false;
            btnOrderDetails.Visible = false;

        }

        private void menuSizes_Click(object sender, EventArgs e)
        {
            currentTable = "sizes";
            string query = "SELECT * FROM sizes";
            ExecuteLoad(query);
            btnToggleRole.Visible = false;
            cmdOrderStatus.Visible = false;
            btnUpdateStatus.Visible = false;
            btnOrderDetails.Visible = false;

        }

        private void menuInventory_Click(object sender, EventArgs e)
        {
            currentTable = "product_inventory";
            string query = @"
        SELECT p.model_name AS 'Товар', s.size_value AS 'Розмір', i.stock_quantity AS 'Кількість'
        FROM product_inventory i
        JOIN products p ON i.product_id = p.id
        JOIN sizes s ON i.size_id = s.id";
            ExecuteLoad(query);
            btnToggleRole.Visible = false;
            cmdOrderStatus.Visible = false;
            btnUpdateStatus.Visible = false;
            btnOrderDetails.Visible = false;

        }

        private void menuUsers_Click(object sender, EventArgs e)
        {
            currentTable = "users";
            string query = "Select * from users";
            ExecuteLoad(query);
            btnToggleRole.Visible = true;
            cmdOrderStatus.Visible = false;
            btnUpdateStatus.Visible = false;
            btnOrderDetails.Visible = false;

        }

        private void menuOrders_Click(object sender, EventArgs e)
        {
            currentTable = "orders";
            btnToggleRole.Visible = false;
            cmdOrderStatus.Visible = true;
            btnUpdateStatus.Visible = true;
            btnOrderDetails.Visible = true;
            try
            {
                using (MySqlConnection conn = new MySqlConnection(connectionString))
                {
                    conn.Open();
                    string query = @"SELECT o.id AS 'Номер', u.full_name AS 'Клієнт', o.total_amount AS 'Сума (UAH)', 
                                    o.status AS 'Статус', o.created_at AS 'Дата створення' 
                             FROM orders o 
                             JOIN users u ON o.user_id = u.id 
                             ORDER BY o.created_at DESC";
                    MySqlDataAdapter adapter = new MySqlDataAdapter(query, conn);
                    DataTable dt = new DataTable();
                    adapter.Fill(dt);

                    Dictionary<string, string> statusGridMap = new Dictionary<string, string>
                    {
                        { "pending", "В обробці" },
                        { "paid", "Оплачено" },
                        { "shipped", "Відправлено" },
                        { "delivered", "Доставлено" },
                        { "cancelled", "Скасовано" }
                    };

                    foreach (DataRow row in dt.Rows)
                    {
                        string rawStatus = row["Статус"].ToString();
                        if (statusGridMap.ContainsKey(rawStatus))
                        {
                            row["Статус"] = statusGridMap[rawStatus];
                        }
                    }

                    dataGridViewMain.DataSource = dt;
                }
            }
            catch (Exception ex)
            {
                MessageBox.Show("Помилка при завантаженні замовлень: " + ex.Message, "Помилка", MessageBoxButtons.OK, MessageBoxIcon.Error);
            }
        }

        private void addBtn_Click(object sender, EventArgs e)
        {
            if (currentTable == "products")
            {
                ProductsForm productsForm = new ProductsForm();
                if (productsForm.ShowDialog() == DialogResult.OK)
                {
                    RefreshData();
                }
            }
            else if (currentTable == "categories")
            {
                CategoryForm addCatForm = new CategoryForm();
                if (addCatForm.ShowDialog() == DialogResult.OK)
                {
                    RefreshData();
                }

            }
            else
            {
                MessageBox.Show("Спочатку виберіть таблицю в меню (наприклад, Товари).", "Інформація", MessageBoxButtons.OK, MessageBoxIcon.Information);
            }
        }

        private void editBtn_Click(object sender, EventArgs e)
        {
            if (currentTable == "products")
            {
                if (dataGridViewMain.CurrentRow != null)
                {
                    int productId = Convert.ToInt32(dataGridViewMain.CurrentRow.Cells[0].Value);
                    ProductsForm productsForm = new ProductsForm(productId);
                    if (productsForm.ShowDialog() == DialogResult.OK)
                    {
                        RefreshData();
                    }
                }
                else
                {
                    MessageBox.Show("Будь ласка, виберіть запис для редагування.", "Увага", MessageBoxButtons.OK, MessageBoxIcon.Warning);
                }
            }
            else if (currentTable == "categories")
            {
                if (dataGridViewMain.CurrentRow != null)
                {
                    int catId = Convert.ToInt32(dataGridViewMain.CurrentRow.Cells[0].Value);
                    CategoryForm catEditForm = new CategoryForm(catId);
                    if (catEditForm.ShowDialog() == DialogResult.OK)
                    {
                        RefreshData();
                    }
                }
                else
                {
                    MessageBox.Show("Редагування для цієї таблиці ще не реалізовано.", "Інформація", MessageBoxButtons.OK, MessageBoxIcon.Information);
                }
            }
        }

        private void deleteBtn_Click(object sender, EventArgs e)
        {
            if (dataGridViewMain.CurrentRow == null || string.IsNullOrEmpty(currentTable))
            {
                MessageBox.Show("Будь ласка, виберіть запис для видалення.", "Увага", MessageBoxButtons.OK, MessageBoxIcon.Warning);
                return;
            }

            if (currentTable == "product_inventory")
            {
                MessageBox.Show("Видалення зі складу поки не реалізовано (потрібен складний ключ).");
                return;
            }

            if (MessageBox.Show("Ви впевнені, що хочете видалити цей запис?", "Підтвердження", MessageBoxButtons.YesNo, MessageBoxIcon.Question) == DialogResult.Yes)
            {
                try
                {
                    int recordId = Convert.ToInt32(dataGridViewMain.CurrentRow.Cells[0].Value);

                    using (MySqlConnection conn = new MySqlConnection(connectionString))
                    {
                        conn.Open();
                        string query = $"DELETE FROM {currentTable} WHERE id=@Id";
                        using (MySqlCommand cmd = new MySqlCommand(query, conn))
                        {
                            cmd.Parameters.AddWithValue("@Id", recordId);
                            cmd.ExecuteNonQuery();
                        }
                    }
                    MessageBox.Show("Запис успішно видалено!", "Успіх", MessageBoxButtons.OK, MessageBoxIcon.Information);
                    RefreshData();
                }
                catch (Exception ex)
                {
                    MessageBox.Show("Помилка при видаленні: " + ex.Message, "Помилка", MessageBoxButtons.OK, MessageBoxIcon.Error);
                }
            }
        }

        private void RefreshData()
        {
            switch (currentTable)
            {
                case "categories":
                    menuCategories_Click(null, null);
                    break;
                case "products":
                    menuProducts_Click(null, null);
                    break;
                case "sizes":
                    menuSizes_Click(null, null);

                    break;
                case "product_inventory":
                    menuInventory_Click(null, null);

                    break;
                case "users":
                    menuUsers_Click(null, null);

                    break;
                case "orders":
                    menuOrders_Click(null, null);

                    break;
            }

        }

        private void statusStrip1_ItemClicked(object sender, ToolStripItemClickedEventArgs e)
        {

        }

        private void btnToggleRole_Click(object sender, EventArgs e)
        {
            if (currentTable == "users" && dataGridViewMain.CurrentRow != null)
            {
                try
                {
                    int userId = Convert.ToInt32(dataGridViewMain.CurrentRow.Cells["id"].Value);
                    string currentRole = dataGridViewMain.CurrentRow.Cells["role"].Value.ToString();
                    string newRole = (currentRole == "admin") ? "customer" : "admin";
                    DialogResult dialog = MessageBox.Show($"Ви впевненні, що хочете змінити роль цього користувача на {newRole} ?", "Підтвердження", MessageBoxButtons.YesNo, MessageBoxIcon.Question);
                    if (dialog == DialogResult.Yes)
                    {
                        using (MySqlConnection conn = new MySqlConnection(connectionString))
                        {
                            conn.Open();
                            string query = $"UPDATE users SET role = '{newRole}' WHERE id = @Id";

                            using (MySqlCommand cmd = new MySqlCommand(query, conn))
                            {
                                cmd.Parameters.AddWithValue("@Id", userId);
                                cmd.ExecuteNonQuery();
                            }
                        }
                        MessageBox.Show("Роль користувача успішно змінена!", "Успіх", MessageBoxButtons.OK, MessageBoxIcon.Information);
                        menuUsers_Click(null, null);
                    }
                }
                catch (Exception ex)
                {
                    MessageBox.Show("Помилка при зміні ролі: " + ex.Message, "Помилка", MessageBoxButtons.OK, MessageBoxIcon.Error);
                }
            }
            else
            {
                MessageBox.Show("Будь ласка, виберіть користувача для зміни ролі.", "Увага", MessageBoxButtons.OK, MessageBoxIcon.Warning);
            }
        }

        private void btnUpdateStatus_Click(object sender, EventArgs e)
        {
            if (currentTable == "orders" && dataGridViewMain.CurrentRow != null)
            {
                if (cmdOrderStatus.SelectedValue == null)
                {
                    MessageBox.Show("Оберіть новий статус зі списку!", "Увага");
                    return;
                }

                int orderId = Convert.ToInt32(dataGridViewMain.CurrentRow.Cells["Номер"].Value);

                string newStatus = cmdOrderStatus.SelectedValue.ToString();

                try
                {
                    using (MySqlConnection conn = new MySqlConnection(connectionString))
                    {
                        conn.Open();
                        string query = "UPDATE orders SET status = @Status WHERE id = @Id";
                        using (MySqlCommand cmd = new MySqlCommand(query, conn))
                        {
                            cmd.Parameters.AddWithValue("@Status", newStatus);
                            cmd.Parameters.AddWithValue("@Id", orderId);
                            cmd.ExecuteNonQuery();
                        }
                    }
                    MessageBox.Show("Статус замовлення оновлено!", "Успіх", MessageBoxButtons.OK, MessageBoxIcon.Information);
                    menuOrders_Click(null, null);
                }
                catch (Exception ex)
                {
                    MessageBox.Show("Помилка: " + ex.Message, "Помилка");
                }
            }
            else
            {
                MessageBox.Show("Оберіть замовлення в таблиці.", "Увага");
            }
        }

        private void btnOrderDetails_Click(object sender, EventArgs e)
        {

        }

        private void InitializeStatusComboBox()
        {
            var statuses = new List<KeyValuePair<string, string>>()
            {
                new KeyValuePair<string, string>("pending", "В обробці"),
                new KeyValuePair<string, string>("paid", "Оплачено"),
                new KeyValuePair<string, string>("shipped", "Відправлено"),
                new KeyValuePair<string, string>("delivered", "Доставлено"),
                new KeyValuePair<string, string>("cancelled", "Скасовано")
            };

            cmdOrderStatus.DataSource = statuses;
            cmdOrderStatus.DisplayMember = "Value";
            cmdOrderStatus.ValueMember = "Key";
        }

        private void StyleDataGrid()
        {
            dataGridViewMain.BorderStyle = BorderStyle.None;
            dataGridViewMain.AlternatingRowsDefaultCellStyle.BackColor = Color.FromArgb(238, 239, 249);
            dataGridViewMain.CellBorderStyle = DataGridViewCellBorderStyle.SingleHorizontal;
            dataGridViewMain.DefaultCellStyle.SelectionBackColor = Color.DarkTurquoise;
            dataGridViewMain.DefaultCellStyle.SelectionForeColor = Color.WhiteSmoke;
            dataGridViewMain.BackgroundColor = Color.White;

            dataGridViewMain.EnableHeadersVisualStyles = false;
            dataGridViewMain.ColumnHeadersBorderStyle = DataGridViewHeaderBorderStyle.None;
            dataGridViewMain.ColumnHeadersDefaultCellStyle.BackColor = Color.FromArgb(20, 25, 72);
            dataGridViewMain.ColumnHeadersDefaultCellStyle.ForeColor = Color.White;
            dataGridViewMain.ColumnHeadersDefaultCellStyle.Font = new Font("Segoe UI", 10, FontStyle.Bold);
            dataGridViewMain.ColumnHeadersHeight = 40;

            dataGridViewMain.DefaultCellStyle.Font = new Font("Segoe UI", 10);
            dataGridViewMain.RowTemplate.Height = 35;
            dataGridViewMain.SelectionMode = DataGridViewSelectionMode.FullRowSelect;
            dataGridViewMain.ReadOnly = true;
            dataGridViewMain.AllowUserToAddRows = false;
        }

        private void cmdOrderStatus_SelectedIndexChanged(object sender, EventArgs e)
        {

        }

        private void label1_Click(object sender, EventArgs e)
        {

        }

        private void btnOrderDetails_Click_1(object sender, EventArgs e)
        {
            if (currentTable == "orders" && dataGridViewMain.CurrentRow != null)
            {
                int orderId = Convert.ToInt32(dataGridViewMain.CurrentRow.Cells["Номер"].Value);
                OrderDetailsForm detailsForm = new OrderDetailsForm(orderId);
                detailsForm.ShowDialog();
            }
            else
            {
                MessageBox.Show("Оберіть замовлення в таблиці.", "Увага");
            }
        }

        private void dataGridViewMain_CellClick(object sender, DataGridViewCellEventArgs e)
        {
            if(currentTable == "orders" && dataGridViewMain.CurrentRow != null)
            {
                string currentGridStatus = dataGridViewMain.CurrentRow.Cells["Статус"].Value.ToString();
                cmdOrderStatus.Text = currentGridStatus;
            }
        }
    }

}


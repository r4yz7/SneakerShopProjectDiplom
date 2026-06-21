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

namespace SneakerShopAdminPanel
{
    public partial class OrderDetailsForm : Form
    {
        private int currentOrderId;
        public OrderDetailsForm(int currentOrderId)
        {
            InitializeComponent();
            this.currentOrderId = currentOrderId;
            this.Text = $"Деталі замовлення №{currentOrderId}";
        }

        private void OrderDetailsForm_Load(object sender, EventArgs e)
        {
            try
            {
                using (MySqlConnection conn = new MySqlConnection("server=localhost;port=3307;database=SneakerStore;uid=root;password=;"))
                {
                    conn.Open();

                    string queryItems = @"SELECT p.model_name AS 'Модель', s.size_value AS 'Розмір', 
                                         oi.quantity AS 'Кількість шт.', oi.price_at_purchase AS 'Ціна (UAH)' 
                                  FROM order_items oi
                                  JOIN products p ON oi.product_id = p.id
                                  JOIN sizes s ON oi.size_id = s.id
                                  WHERE oi.order_id = @OrderId";

                    MySqlDataAdapter adapter = new MySqlDataAdapter(queryItems, conn);
                    adapter.SelectCommand.Parameters.AddWithValue("@OrderId", currentOrderId);
                    DataTable dt = new DataTable();
                    adapter.Fill(dt);
                    dgvDetails.DataSource = dt;

                    string queryOrderInfo = @"SELECT o.shipping_address, o.contact_phone, u.full_name 
                                      FROM orders o
                                      LEFT JOIN users u ON o.user_id = u.id
                                      WHERE o.id = @OrderId";

                    using (MySqlCommand cmd = new MySqlCommand(queryOrderInfo, conn))
                    {
                        cmd.Parameters.AddWithValue("@OrderId", currentOrderId);
                        using (MySqlDataReader reader = cmd.ExecuteReader())
                        {
                            if (reader.Read())
                            {
                                string name = reader["full_name"] != DBNull.Value ? reader["full_name"].ToString() : "Гість";
                                string address = reader["shipping_address"].ToString();
                                string phone = reader["contact_phone"].ToString();

                                lblAddress.Text = $"Адреса: {address}";
                                lblPhone.Text = $"Телефон: {phone}";

                            }
                        }
                    }
                }
            }
            catch (Exception ex)
            {
                MessageBox.Show("Помилка при завантаженні: " + ex.Message, "Помилка", MessageBoxButtons.OK, MessageBoxIcon.Error);
            }
        }
    }
}


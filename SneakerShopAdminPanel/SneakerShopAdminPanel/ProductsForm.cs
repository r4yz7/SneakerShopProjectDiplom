using MySql.Data.MySqlClient;
using System;
using System.Collections.Generic;
using System.ComponentModel;
using System.Data;
using System.Drawing;
using System.IO;
using System.Linq;
using System.Text;
using System.Threading.Tasks;
using System.Windows.Forms;

namespace SneakerShopAdminPanel
{
        public partial class ProductsForm : Form
    {
        private string connectionString = "server=localhost;port=3307;database=SneakerStore;uid=root;password=;";

        private List<string> selectedImagePaths = new List<string>();
        private int editProductId = 0;

        private BindingList<InventoryItem> tempInventory = new BindingList<InventoryItem>();
        public ProductsForm()
        {
            InitializeComponent();
        }
        public ProductsForm(int productId)
        {
            InitializeComponent();
            editProductId = productId;
            this.Text = "Редагування товару";
        }

        private void ProductsForm_Load(object sender, EventArgs e)
        {
            cmbGender.Items.AddRange(new string[] { "male", "female", "unisex" });
            cmbGender.SelectedIndex = 2;
            dgvSizes.DataSource = tempInventory;
            dgvSizes.Columns["SizeId"].Visible = false;
            LoadComboBoxes();
            if (editProductId > 0)
            {
                LoadProductData();
            }
        }

        private void LoadComboBoxes()
        {
            try
            {
                using (MySqlConnection conn = new MySqlConnection(connectionString))
                {
                    conn.Open();
                    string query = "SELECT id,name FROM categories";
                    MySqlDataAdapter adapter = new MySqlDataAdapter(query, conn);
                    DataTable dt = new DataTable();
                    adapter.Fill(dt);
                    cmbCategory.DataSource = dt;
                    cmbCategory.DisplayMember = "name";
                    cmbCategory.ValueMember = "id";

                    string querySizes = "SELECT id, size_value FROM sizes ORDER BY size_value ASC";
                    MySqlDataAdapter adapterSizes = new MySqlDataAdapter(querySizes, conn);
                    DataTable dtSizes = new DataTable();
                    adapterSizes.Fill(dtSizes);
                    cmbSizes.DataSource = dtSizes;
                    cmbSizes.DisplayMember = "size_value";
                    cmbSizes.ValueMember = "id";
                }
            }
            catch (Exception ex)
            {
                MessageBox.Show("Помилка при завантаженні: " + ex.Message);
            }
        }

        private void btnSave_Click(object sender, EventArgs e)
        {
            if (editProductId == 0 && (selectedImagePaths == null || selectedImagePaths.Count == 0))
            {
                MessageBox.Show("Оберіть хоча б одну фотографію.", "Увага"); return;
            }
            if (string.IsNullOrWhiteSpace(txtModelName.Text) || string.IsNullOrWhiteSpace(txtPrice.Text))
            {
                MessageBox.Show("Введіть назву та ціну.", "Увага"); return;
            }
            if (tempInventory.Count == 0)
            {
                MessageBox.Show("Додайте хоча б один розмір до списку!", "Увага"); return;
            }

            string priceStr = txtPrice.Text.Replace('.', ',');
            if (!decimal.TryParse(priceStr, out decimal finalPrice) || finalPrice <= 0)
            {
                MessageBox.Show("Ціна вказана некоректно!", "Помилка"); return;
            }

            string safeFileName = string.Join("_", txtModelName.Text.Trim().Split(Path.GetInvalidFileNameChars())).Replace(" ", "_");
            string imagesFolder = @"C:\ospanel\domains\SneakerShopSite\Images";
            if (!Directory.Exists(imagesFolder)) Directory.CreateDirectory(imagesFolder);
            try
            {
                using (MySqlConnection conn = new MySqlConnection(connectionString))
                {
                    conn.Open();
                    using (MySqlTransaction transaction = conn.BeginTransaction())
                    {
                        List<string> copiedFiles = new List<string>();

                        try
                        {
                            long newProductId = 0;

                            if (editProductId == 0)
                            {
                                string queryProduct = @"INSERT INTO products (category_id, gender, model_name, sku, price, description, is_active) 
                        VALUES (@CategoryId, @Gender, @ModelName, @Sku, @Price, @Desc, @IsActive)";
                                using (MySqlCommand cmd = new MySqlCommand(queryProduct, conn, transaction))
                                {
                                    cmd.Parameters.AddWithValue("@CategoryId", cmbCategory.SelectedValue);
                                    cmd.Parameters.AddWithValue("@Gender", cmbGender.SelectedItem?.ToString() ?? "unisex");
                                    cmd.Parameters.AddWithValue("@ModelName", txtModelName.Text.Trim());
                                    cmd.Parameters.AddWithValue("@Sku", txtSku.Text.Trim());
                                    cmd.Parameters.AddWithValue("@Price", finalPrice);
                                    cmd.Parameters.AddWithValue("@Desc", txtDescription.Text.Trim());
                                    cmd.Parameters.AddWithValue("@IsActive", chkIsActive.Checked ? 1 : 0);
                                    cmd.ExecuteNonQuery();
                                    newProductId = cmd.LastInsertedId;
                                }
                            }
                            else
                            {
                                string queryUpdate = @"UPDATE products 
                       SET category_id=@CategoryId, gender=@Gender, model_name=@ModelName, 
                           sku=@Sku, price=@Price, description=@Desc, is_active=@IsActive 
                       WHERE id=@Id";
                                using (MySqlCommand cmd = new MySqlCommand(queryUpdate, conn, transaction))
                                {
                                    cmd.Parameters.AddWithValue("@Id", editProductId);
                                    cmd.Parameters.AddWithValue("@CategoryId", cmbCategory.SelectedValue);
                                    cmd.Parameters.AddWithValue("@Gender", cmbGender.SelectedItem?.ToString() ?? "unisex");
                                    cmd.Parameters.AddWithValue("@ModelName", txtModelName.Text.Trim());
                                    cmd.Parameters.AddWithValue("@Sku", txtSku.Text.Trim());
                                    cmd.Parameters.AddWithValue("@Price", finalPrice);
                                    cmd.Parameters.AddWithValue("@Desc", txtDescription.Text.Trim());
                                    cmd.Parameters.AddWithValue("@IsActive", chkIsActive.Checked ? 1 : 0);
                                    cmd.ExecuteNonQuery();
                                    newProductId = editProductId;
                                }
                            }

                            if (editProductId > 0 && selectedImagePaths.Count > 0)
                            {
                                using (MySqlCommand cmdDelImg = new MySqlCommand("DELETE FROM product_images WHERE product_id = @ProductId", conn, transaction))
                                {
                                    cmdDelImg.Parameters.AddWithValue("@ProductId", editProductId);
                                    cmdDelImg.ExecuteNonQuery();
                                }
                            }

                            if (selectedImagePaths.Count > 0)
                            {
                                string queryImage = "INSERT INTO product_images (product_id, image_url, is_main) VALUES (@ProductId, @ImageUrl, @IsMain)";
                                using (MySqlCommand cmdImg = new MySqlCommand(queryImage, conn, transaction))
                                {
                                    for (int i = 0; i < selectedImagePaths.Count; i++)
                                    {
                                        string originalPath = selectedImagePaths[i];
                                        string fileExt = Path.GetExtension(originalPath);
                                        string newImgName = $"{safeFileName}_{Guid.NewGuid()}_{i + 1}{fileExt}";
                                        string destPath = Path.Combine(imagesFolder, newImgName);

                                        File.Copy(originalPath, destPath, true);
                                        copiedFiles.Add(destPath);

                                        cmdImg.Parameters.Clear();
                                        cmdImg.Parameters.AddWithValue("@ProductId", newProductId);
                                        cmdImg.Parameters.AddWithValue("@ImageUrl", "Images/" + newImgName);
                                        cmdImg.Parameters.AddWithValue("@IsMain", i == 0 ? 1 : 0);
                                        cmdImg.ExecuteNonQuery();
                                    }
                                }
                            }

                            if (editProductId > 0)
                            {
                                using (MySqlCommand cmdDelInv = new MySqlCommand("DELETE FROM product_inventory WHERE product_id = @ProdId", conn, transaction))
                                {
                                    cmdDelInv.Parameters.AddWithValue("@ProdId", editProductId);
                                    cmdDelInv.ExecuteNonQuery();
                                }
                            }

                            string queryInv = "INSERT INTO product_inventory (product_id, size_id, stock_quantity) VALUES (@ProdId, @SizeId, @Qty)";
                            using (MySqlCommand cmdInv = new MySqlCommand(queryInv, conn, transaction))
                            {
                                foreach (var item in tempInventory)
                                {
                                    cmdInv.Parameters.Clear();
                                    cmdInv.Parameters.AddWithValue("@ProdId", newProductId);
                                    cmdInv.Parameters.AddWithValue("@SizeId", item.SizeId);
                                    cmdInv.Parameters.AddWithValue("@Qty", item.Quantity);
                                    cmdInv.ExecuteNonQuery();
                                }
                            }

                            transaction.Commit();
                            MessageBox.Show(editProductId == 0 ? "Товар успішно додано!" : "Товар успішно оновлено!", "Успіх", MessageBoxButtons.OK, MessageBoxIcon.Information);
                            this.DialogResult = DialogResult.OK;
                            this.Close();
                        }
                        catch (Exception exTrans)
                        {
                            transaction.Rollback();
                            foreach (string file in copiedFiles) if (File.Exists(file)) File.Delete(file);
                            MessageBox.Show("Помилка запису в базу: " + exTrans.Message, "Помилка");
                        }
                    }
                }
            }
            catch (Exception ex)
            {
                MessageBox.Show("Помилка підключення: " + ex.Message, "Помилка");
            }
        }

        private void btnSelectImage_Click(object sender, EventArgs e)
        {
            using (OpenFileDialog ofd = new OpenFileDialog())
            {
                ofd.Filter = "Image Files|*.jpg;*.jpeg;*.png;*.bmp;*.webp";
                ofd.Title = "Оберіть фотографії кросівок (можна декілька)";
                ofd.Multiselect = true;

                if (ofd.ShowDialog() == DialogResult.OK)
                {
                    foreach (string file in ofd.FileNames)
                    {
                        if (!selectedImagePaths.Contains(file))
                        {
                            selectedImagePaths.Add(file);
                            listImages.Items.Add(System.IO.Path.GetFileName(file));
                        }
                    }

                    if (selectedImagePaths.Count > 0)
                    {
                        try
                        {
                            using (var stream = new System.IO.FileStream(selectedImagePaths[0], System.IO.FileMode.Open, System.IO.FileAccess.Read))
                            {
                                picPreview.Image = System.Drawing.Image.FromStream(stream);
                            }
                        }
                        catch (Exception ex)
                        {
                            MessageBox.Show("Помилка при завантаженні зображення: " + ex.Message, "Помилка", MessageBoxButtons.OK, MessageBoxIcon.Error);
                        }
                    }
                }
            }
        }

        private void LoadProductData()
        {
            tempInventory.Clear();
            try
            {
                using (MySqlConnection conn = new MySqlConnection(connectionString))
                {
                    conn.Open();

                    string query = "SELECT * FROM products WHERE id = @Id";
                    using (MySqlCommand cmd = new MySqlCommand(query, conn))
                    {
                        cmd.Parameters.AddWithValue("@Id", editProductId);
                        using (MySqlDataReader reader = cmd.ExecuteReader())
                        {
                            if (reader.Read())
                            {
                                txtModelName.Text = reader["model_name"].ToString();
                                txtSku.Text = reader["sku"].ToString();
                                txtPrice.Text = reader["price"].ToString();
                                cmbCategory.SelectedValue = Convert.ToInt32(reader["category_id"]);
                                chkIsActive.Checked = Convert.ToInt32(reader["is_active"]) == 1;
                                txtDescription.Text = reader["description"].ToString();
                                cmbGender.SelectedItem = reader["gender"].ToString();
                            }
                        }
                    } 

                    string queryInv = @"SELECT pi.size_id, s.size_value, pi.stock_quantity 
                                FROM product_inventory pi
                                JOIN sizes s ON pi.size_id = s.id
                                WHERE pi.product_id = @Id";

                    using (MySqlCommand cmdInv = new MySqlCommand(queryInv, conn))
                    {
                        cmdInv.Parameters.AddWithValue("@Id", editProductId);
                        using (MySqlDataReader readerInv = cmdInv.ExecuteReader())
                        {
                            while (readerInv.Read())
                            {
                                tempInventory.Add(new InventoryItem
                                {
                                    SizeId = Convert.ToInt32(readerInv["size_id"]),
                                    SizeValue = readerInv["size_value"].ToString(),
                                    Quantity = Convert.ToInt32(readerInv["stock_quantity"])
                                });
                            }
                        }
                    }
                }
            }
            catch (Exception ex)
            {
                MessageBox.Show("Помилка при завантаженні даних товару: " + ex.Message, "Помилка", MessageBoxButtons.OK, MessageBoxIcon.Error);
            }
        }

        private void txtPrice_KeyPress(object sender, KeyPressEventArgs e)
        {
            if (!char.IsControl(e.KeyChar) && !char.IsDigit(e.KeyChar) && e.KeyChar != ',' && e.KeyChar != '.')
            {
                e.Handled = true;
            }

            if (e.KeyChar == '.')
            {
                e.KeyChar = ',';
            }

            if (e.KeyChar == ',' && (sender as TextBox).Text.IndexOf(',') > -1)
            {
                e.Handled = true;
            }
        }

        private void btnCancel_Click(object sender, EventArgs e)
        {

        }

        private void btnAddSize_Click(object sender, EventArgs e)
        {
            if(cmbSizes.SelectedValue == null)
            {
                MessageBox.Show("Оберіть розмір для додавання.");
                return;
            }
            int sId = Convert.ToInt32(cmbSizes.SelectedValue);
            string sVal = cmbSizes.Text;
            int qty = (int)nudQuantity.Value;

            if (qty <= 0)
            {
                MessageBox.Show("Кількість має бути більше нуля.");
                return;
            }

            var existing = tempInventory.FirstOrDefault(i => i.SizeId == sId);
            if(existing != null) {
                existing.Quantity += qty;
                dgvSizes.Refresh();
            }
            else
            {
                tempInventory.Add(new InventoryItem { SizeId = sId, SizeValue = sVal, Quantity = qty });
            }
        }

        private void chkIsActive_CheckedChanged(object sender, EventArgs e)
        {

        }

        private void label2_Click(object sender, EventArgs e)
        {

        }
    }

    public class InventoryItem
    {
        public int SizeId { get; set; }
        [DisplayName("Розмір")]
        public string SizeValue { get; set; }
        [DisplayName("Кількість на складі")]
        public int Quantity { get; set; }
    }
}
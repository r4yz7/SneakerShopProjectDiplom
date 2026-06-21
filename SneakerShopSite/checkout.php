<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/db.php';
require_once 'includes/header.php';

if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit;
}

$total_price = 0;
foreach ($_SESSION['cart'] as $item) {
    $total_price += $item['price'] * $item['quantity'];
}
?>

<div style="max-width: 600px; margin: 50px auto; font-family: Arial, sans-serif;">
    <h1 style="text-align: center; color: #141948; margin-bottom: 30px;">Оформлення замовлення</h1>
    
    <div style="background: #ffffff; padding: 25px; border-radius: 15px; border: 1px solid #eee; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 30px;">
        <h3 style="color: #141948; margin-top: 0; border-bottom: 2px solid #20b2aa; padding-bottom: 10px;">Ваше замовлення:</h3>
        
        <?php foreach ($_SESSION['cart'] as $item): ?>
            <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f1f1f1;">
                <span style="color: #333;">
                    <?php echo htmlspecialchars($item['name']); ?> 
                    <small style="color: #888;">(р. <?php echo $item['size']; ?>)</small> 
                    x <?php echo $item['quantity']; ?>
                </span>
                <span style="font-weight: bold; color: #141948;">
                    <?php echo number_format($item['price'] * $item['quantity'], 0, ',', ' '); ?> ₴
                </span>
            </div>
        <?php endforeach; ?>

        <div style="text-align: right; margin-top: 20px;">
            <span style="font-size: 1.1rem; color: #666;">Загальна сума:</span><br>
            <span style="font-size: 1.8rem; font-weight: bold; color: #20b2aa;">
                <?php echo number_format($total_price, 0, ',', ' '); ?> ₴
            </span>
        </div>
    </div>

    <form action="place_order.php" method="POST" id="orderForm" style="background: #ffffff; padding: 30px; border-radius: 15px; border: 1px solid #eee; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
        
        <div style="margin-bottom: 20px; position: relative;">
            <label style="display: block; font-weight: bold; color: #141948; margin-bottom: 8px;">Місто доставки</label>
            <input type="text" id="np_city_input" placeholder="Почніть вводити місто (напр. Кривий Ріг)..." autocomplete="off" required 
                   style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 1rem; box-sizing: border-box;">
            <div id="np_cities_dropdown" style="position: absolute; width: 100%; max-height: 200px; overflow-y: auto; background: white; border: 1px solid #ddd; border-radius: 8px; z-index: 1000; display: none; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-top: 5px;"></div>
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: bold; color: #141948; margin-bottom: 8px;">Відділення Нової Пошти</label>
            <select id="np_warehouse_select" disabled required 
                    style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 1rem; background: white; cursor: not-allowed; box-sizing: border-box;">
                <option value="">Спочатку оберіть місто</option>
            </select>
        </div>

        <input type="hidden" name="address" id="final_address_field">
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: bold; color: #141948; margin-bottom: 8px;">Номер телефону</label>
            <input type="tel" name="phone" placeholder="+380..." required 
                   style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 1rem; box-sizing: border-box;">
        </div>
        
        <div style="margin-bottom: 25px;">
            <label style="display: block; font-weight: bold; color: #141948; margin-bottom: 8px;">Спосіб оплати</label>
            <select name="payment_method" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 1rem; background: white; cursor: pointer; box-sizing: border-box;">
                <option value="cash">При отриманні</option>
                <option value="card">Картою на сайті</option>
            </select>
        </div>
        
        <button type="submit" 
                style="width: 100%; background: #141948; color: white; border: none; padding: 15px; font-size: 1.2rem; font-weight: bold; border-radius: 10px; cursor: pointer; transition: 0.3s; box-shadow: 0 4px 10px rgba(20, 25, 72, 0.2);">
            ПІДТВЕРДИТИ ЗАМОВЛЕННЯ
        </button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const cityInput = document.getElementById('np_city_input');
    const citiesDropdown = document.getElementById('np_cities_dropdown');
    const warehouseSelect = document.getElementById('np_warehouse_select');
    const finalAddressField = document.getElementById('final_address_field');
    const orderForm = document.getElementById('orderForm');

    let selectedCityName = '';

    cityInput.addEventListener('input', function() {
        const query = this.value.trim();
        if (query.length < 2) {
            citiesDropdown.style.display = 'none';
            return;
        }

        fetch(`api_novaposhta.php?action=searchCity&query=${encodeURIComponent(query)}`)
            .then(res => res.json())
            .then(resData => {
                citiesDropdown.innerHTML = '';
                if (resData.success && resData.data.length > 0) {
                    resData.data.forEach(city => {
                        const div = document.createElement('div');
                        div.textContent = city.Description;
                        div.style.padding = '10px 15px';
                        div.style.cursor = 'pointer';
                        div.style.borderBottom = '1px solid #f1f1f1';
                        
                        div.addEventListener('mouseover', () => div.style.background = '#f9f9ff');
                        div.addEventListener('mouseout', () => div.style.background = 'white');

                        div.addEventListener('click', function() {
                            cityInput.value = city.Description;
                            selectedCityName = city.Description;
                            citiesDropdown.style.display = 'none';
                            loadWarehouses(city.Ref);
                        });
                        citiesDropdown.appendChild(div);
                    });
                    citiesDropdown.style.display = 'block';
                } else {
                    citiesDropdown.style.display = 'none';
                }
            });
    });

    function loadWarehouses(cityRef) {
        warehouseSelect.disabled = true;
        warehouseSelect.style.cursor = 'wait';
        warehouseSelect.innerHTML = '<option value="">Завантаження відділень...</option>';

        fetch(`api_novaposhta.php?action=getWarehouses&cityRef=${cityRef}`)
            .then(res => res.json())
            .then(resData => {
                warehouseSelect.innerHTML = '';
                if (resData.success && resData.data.length > 0) {
                    resData.data.forEach(wh => {
                        const option = document.createElement('option');
                        option.value = wh.Description;
                        option.textContent = wh.Description;
                        warehouseSelect.appendChild(option);
                    });
                    warehouseSelect.disabled = false;
                    warehouseSelect.style.cursor = 'pointer';
                    updateFinalAddress();
                } else {
                    warehouseSelect.innerHTML = '<option value="">Відділень не знайдено</option>';
                }
            });
    }

    warehouseSelect.addEventListener('change', updateFinalAddress);

    function updateFinalAddress() {
        if (selectedCityName && warehouseSelect.value) {
            finalAddressField.value = `${selectedCityName}, ${warehouseSelect.value}`;
        }
    }

    document.addEventListener('click', function(e) {
        if (e.target !== cityInput && e.target !== citiesDropdown) {
            citiesDropdown.style.display = 'none';
        }
    });

    orderForm.addEventListener('submit', function(e) {
        updateFinalAddress();
        if (!finalAddressField.value) {
            e.preventDefault();
            alert('Будь ласка, оберіть місто та відділення доставки.');
        }
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
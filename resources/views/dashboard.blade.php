<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تحكم السيارات والمدفوعات</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 p-6">
    <div class="max-w-5xl mx-auto space-y-6">
        <div class="flex items-center justify-between bg-white p-5 rounded-xl shadow-sm">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">🚗 لوحة تحكم حجز ودفع السيارات</h1>
                <p class="text-sm text-slate-500 mt-1">إدارة السيارات وتنفيذ عمليات الدفع بأمان (Laravel + SQLite)</p>
            </div>
            <button onclick="loadData()" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm hover:bg-slate-700">تحديث البيانات</button>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <!-- إضافة سيارة -->
            <div class="bg-white p-5 rounded-xl shadow-sm">
                <h2 class="font-bold text-lg mb-4">➕ إضافة سيارة جديدة</h2>
                <form onsubmit="addCar(event)" class="space-y-3">
                    <input id="car_name" type="text" placeholder="اسم السيارة (مثلاً: Toyota Corolla)" required class="w-full border rounded-lg p-2.5 text-sm">
                    <input id="car_plate" type="text" placeholder="رقم اللوحة (مثلاً: CAR-101)" required class="w-full border rounded-lg p-2.5 text-sm">
                    <input id="car_price" type="number" step="0.01" placeholder="السعر اليومي ($)" required class="w-full border rounded-lg p-2.5 text-sm">
                    <button type="submit" class="w-full bg-blue-600 text-white py-2.5 rounded-lg font-medium hover:bg-blue-700">حفظ السيارة</button>
                </form>
            </div>

            <!-- تنفيذ دفعة -->
            <div class="bg-white p-5 rounded-xl shadow-sm">
                <h2 class="font-bold text-lg mb-4">💳 تنفيذ دفعة وحجز سيارة</h2>
                <form onsubmit="makePayment(event)" class="space-y-3">
                    <select id="pay_car_id" required class="w-full border rounded-lg p-2.5 text-sm bg-white"></select>
                    <input id="pay_amount" type="number" step="0.01" placeholder="المبلغ المدفوع ($)" required class="w-full border rounded-lg p-2.5 text-sm">
                    <select id="pay_method" class="w-full border rounded-lg p-2.5 text-sm bg-white">
                        <option value="card">بطاقة (Card)</option>
                        <option value="cash">نقدي (Cash)</option>
                        <option value="transfer">تحويل (Transfer)</option>
                    </select>
                    <button type="submit" class="w-full bg-emerald-600 text-white py-2.5 rounded-lg font-medium hover:bg-emerald-700">تأكيد الدفع والحجز</button>
                </form>
            </div>
        </div>

        <!-- جدول السيارات -->
        <div class="bg-white p-5 rounded-xl shadow-sm">
            <h2 class="font-bold text-lg mb-3">📋 قائمة السيارات</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-right border-collapse">
                    <thead>
                        <tr class="border-b bg-slate-50 text-slate-600">
                            <th class="p-3">#</th>
                            <th class="p-3">السيارة</th>
                            <th class="p-3">رقم اللوحة</th>
                            <th class="p-3">السعر اليومي</th>
                            <th class="p-3">الحالة</th>
                        </tr>
                    </thead>
                    <tbody id="cars_table"></tbody>
                </table>
            </div>
        </div>

        <!-- جدول المدفوعات -->
        <div class="bg-white p-5 rounded-xl shadow-sm">
            <h2 class="font-bold text-lg mb-3">🧾 سجل المدفوعات</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-right border-collapse">
                    <thead>
                        <tr class="border-b bg-slate-50 text-slate-600">
                            <th class="p-3">المرجع</th>
                            <th class="p-3">السيارة</th>
                            <th class="p-3">المبلغ</th>
                            <th class="p-3">الطريقة</th>
                            <th class="p-3">الحالة</th>
                        </tr>
                    </thead>
                    <tbody id="payments_table"></tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        async function loadData() {
            const res = await fetch('/api/overview');
            const data = await res.json();

            const carsBody = document.getElementById('cars_table');
            const carSelect = document.getElementById('pay_car_id');
            carsBody.innerHTML = '';
            carSelect.innerHTML = '';

            if (data.cars.length === 0) {
                carsBody.innerHTML = '<tr><td colspan="5" class="p-4 text-center text-slate-400">لا توجد سيارات بعد</td></tr>';
                carSelect.innerHTML = '<option value="">أضيفي سيارة أولاً</option>';
            } else {
                data.cars.forEach(car => {
                    const badge = car.status === 'rented'
                        ? '<span class="bg-amber-100 text-amber-800 px-2.5 py-1 rounded-full text-xs">مؤجرة (rented)</span>'
                        : '<span class="bg-green-100 text-green-800 px-2.5 py-1 rounded-full text-xs">متاحة (available)</span>';

                    carsBody.innerHTML += `<tr class="border-b">
                        <td class="p-3">${car.id}</td>
                        <td class="p-3 font-medium">${car.name}</td>
                        <td class="p-3">${car.plate_number}</td>
                        <td class="p-3">$${car.daily_price}</td>
                        <td class="p-3">${badge}</td>
                    </tr>`;

                    carSelect.innerHTML += `<option value="${car.id}">${car.name} (${car.plate_number})</option>`;
                });
            }

            const paymentsBody = document.getElementById('payments_table');
            paymentsBody.innerHTML = '';
            if (data.payments.length === 0) {
                paymentsBody.innerHTML = '<tr><td colspan="5" class="p-4 text-center text-slate-400">لا توجد مدفوعات بعد</td></tr>';
            } else {
                data.payments.forEach(p => {
                    paymentsBody.innerHTML += `<tr class="border-b">
                        <td class="p-3 font-mono text-xs">${p.reference}</td>
                        <td class="p-3">${p.car ? p.car.name : '-'}</td>
                        <td class="p-3 font-bold text-emerald-700">$${p.amount}</td>
                        <td class="p-3">${p.method}</td>
                        <td class="p-3"><span class="bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-full text-xs">${p.status}</span></td>
                    </tr>`;
                });
            }
        }

        async function addCar(e) {
            e.preventDefault();
            const res = await fetch('/api/cars', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({
                    name: document.getElementById('car_name').value,
                    plate_number: document.getElementById('car_plate').value,
                    daily_price: document.getElementById('car_price').value
                })
            });
            if (res.ok) {
                e.target.reset();
                loadData();
            } else {
                alert('تأكدي أن رقم اللوحة غير مكرر وأن القيم صحيحة.');
            }
        }

        async function makePayment(e) {
            e.preventDefault();
            const res = await fetch('/api/payments', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({
                    car_id: document.getElementById('pay_car_id').value,
                    amount: document.getElementById('pay_amount').value,
                    method: document.getElementById('pay_method').value
                })
            });
            if (res.ok) {
                e.target.reset();
                loadData();
            } else {
                alert('حدث خطأ أثناء تنفيذ الدفع.');
            }
        }

        loadData();
    </script>
</body>
</html>

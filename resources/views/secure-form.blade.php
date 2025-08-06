<!DOCTYPE html>
<html>
<head>
    <title>טופס מאובטח</title>
    <script src="https://cdn.jsdelivr.net/npm/jsencrypt@3.0.0/bin/jsencrypt.min.js"></script>
</head>
<body>
    <h2>הזנת פרטי תשלום</h2>

    <form id="secure-form" method="POST" action="{{ route('secure.submit') }}">
        @csrf

        <input type="text" name="full_name" placeholder="שם מלא" required><br>
        <input type="text" name="phone" placeholder="טלפון" required><br>
        <input type="email" name="email" placeholder="כתובת מייל" required><br>

        <hr>
        <input type="text" id="card_name" placeholder="שם בעל הכרטיס" required><br>
        <input type="text" id="card_id" placeholder="ת.ז." required><br>
        <input type="text" id="card_number" placeholder="מספר כרטיס" required><br>
        <input type="text" id="card_expiry" placeholder="תוקף (MM/YY)" required><br>
        <input type="text" id="card_cvv" placeholder="3 ספרות בגב" required><br>
        <input type="number" id="installments" placeholder="מספר תשלומים" required><br>

        <input type="hidden" name="encrypted_data" id="encrypted_data">
        <button type="submit">שליחה</button>
    </form>

    <script>
        const form = document.getElementById('secure-form');
        const publicKey = `-----BEGIN PUBLIC KEY-----
[הדביקי כאן את תוכן public.pem]
-----END PUBLIC KEY-----`;

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const sensitiveData = {
                card_name: document.getElementById('card_name').value,
                card_id: document.getElementById('card_id').value,
                card_number: document.getElementById('card_number').value,
                card_expiry: document.getElementById('card_expiry').value,
                card_cvv: document.getElementById('card_cvv').value,
                installments: document.getElementById('installments').value
            };

            const encrypt = new JSEncrypt();
            encrypt.setPublicKey(publicKey);
            const encrypted = encrypt.encrypt(JSON.stringify(sensitiveData));

            document.getElementById('encrypted_data').value = encrypted;
            form.submit();
        });
    </script>
</body>
</html>

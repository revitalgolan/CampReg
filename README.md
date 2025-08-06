
# CampRegSecureForm

אפליקציית Laravel בסיסית עם טופס מאובטח להזנת פרטי תשלום — הנתונים הרגישים מוצפנים בצד לקוח באמצעות RSA לפני שנשלחים לשרת.

## איך להתקין

1. התקנת Laravel:
```
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
```

2. שימי את המפתח הציבורי `public.pem` בתיקיית `resources/views/`.

3. הריצי את הפרויקט:
```
php artisan serve
```

4. גשי אל `/secure-form` כדי להזין טופס.

---

## פענוח

להצגת הנתונים (מקומית):
```bash
echo "ENCRYPTED_STRING_HERE" | openssl rsautl -decrypt -inkey private.pem
```

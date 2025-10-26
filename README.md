# PHP Tour Price Calculator

یک پروژه‌ی ساده‌ی PHP برای محاسبه‌ی قیمت تور مسافرتی بر اساس اطلاعات کاربر از جمله کشور مقصد، نوع اقامت، تعداد شب‌ها، بزرگسالان، کودکان و خدمات اضافی.

---

## ویژگی‌ها
- فرم رزرو تور با ورودی‌های کاربر (نام، ایمیل، کشور، تاریخ‌ها، تعداد نفرات، نوع اتاق و خدمات اضافی)
- محاسبه‌ی خودکار قیمت کل تور با در نظر گرفتن:
- قیمت پایه هر کشور
- هزینه‌ی اقامت بر اساس نوع هتل
- تخفیف برای کودکان (۵۰٪)
- خدمات اضافی مانند بیمه، ترانسفر و گشت شهری
- نمایش خلاصه‌ی رزرو با گزینه‌ی **چاپ**
- پشتیبانی از زبان فارسی و راست‌چین (RTL)

---

## نحوه‌ی محاسبه قیمت
1. قیمت پایه هر کشور × تعداد بزرگسال
2. نصف قیمت پایه برای هر کودک
3. هزینه اقامت (تعداد شب‌ها × نفرات × قیمت هر شب)
4. مجموع هزینه‌ی خدمات اضافی انتخاب‌شده

---

## نحوه اجرا
1. فایل‌ها را در یک پوشه‌ی محلی (مثلاً `tour/`) قرار دهید.
2. مطمئن شوید که PHP روی سیستم شما نصب است (مثلاً با XAMPP یا WAMP).
3. پروژه را در مرورگر باز کنید:
http://localhost/tour/process.php
4. فرم را پر کنید و دکمه‌ی **رزرو** را بزنید تا خلاصه‌ی رزرو و قیمت نهایی را ببینید.

---

## تکنولوژی‌های استفاده‌شده
- PHP 8+
- HTML5
- CSS (درون‌خطی برای استایل چاپ)
- UTF-8 Encoding برای پشتیبانی فارسی

---

- ساخته‌شده برای تمرین PHP و پروژه‌های آموزشی.
- ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------
# PHP Tour Price Calculator

A simple PHP project for calculating the total price of a travel tour based on user inputs such as destination country, accommodation type, number of nights, adults, children, and additional services.

---

## Features
- Tour reservation form with user inputs (name, email, country, dates, number of travelers, room type, and extra services)
- Automatic calculation of total tour price considering:
- Base price for each country
- Accommodation cost per night
- 50% discount for children
- Optional services (insurance, airport transfer, city tour)
- Displays a booking summary with a **Print** option
- Full Persian (RTL) layout support

---

## Price Calculation
1. Base price per country × number of adults
2. 50% of base price per child
3. Accommodation cost (nights × total travelers × price per night)
4. Additional selected service costs

---

## How to Run
1. Place all files in a local folder (e.g., `tour/`).
2. Make sure PHP is installed (for example, using XAMPP or WAMP).
3. Open the project in your browser:

http://localhost/tour/process.php
4. Fill out the form and click **Reserve** to see the booking summary and total price.

---

##  Technologies Used
- PHP 8+
- HTML5
- CSS (inline styles for print layout)
- UTF-8 Encoding for Persian support



Built for PHP learning and educational purposes.





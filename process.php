<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $country = htmlspecialchars($_POST["country"]);
    $numNights = intval($_POST["num_nights"]);
    $numAdults = intval($_POST["num_adults"]);
    $numChildren = intval($_POST["num_children"]);
    $accommodation = htmlspecialchars($_POST["accommodation"]);
    $options = isset($_POST["options"]) ? $_POST["options"] : [];

    // تعریف قیمت پایه تور برای هر کشور (به ازای هر نفر برای کل سفر - بدون اقامت)
    $basePrices = [
        "turkey" => 1000000,
        "dubai" => 1500000,
        "malaysia" => 1200000,
        "thailand" => 1400000,
    ];

    // تعریف هزینه اقامت بر اساس نوع هتل (به ازای هر نفر در هر شب)
    $accommodationPricesPerNight = [
        "3_star" => 150000,
        "4_star" => 250000,
        "5_star" => 400000,
    ];

    // تعریف هزینه خدمات اضافی (به ازای هر نفر برای کل سفر)
    $optionPrices = [
        "transfer" => 200000,
        "insurance" => 150000,
        "city_tour" => 300000,
    ];

    // محاسبه قیمت کل تور
    $totalPrice = $basePrices[$country] * $numAdults;
    $totalPrice += ($basePrices[$country] * 0.5) * $numChildren; // تخفیف 50% برای کودکان (فرضی)

    // محاسبه هزینه اقامت
    $totalPrice += $accommodationPricesPerNight[$accommodation] * ($numAdults + $numChildren) * $numNights;

    // اضافه کردن هزینه خدمات اضافی انتخاب شده
    foreach ($options as $option) {
        if (isset($optionPrices[$option])) {
            $totalPrice += $optionPrices[$option] * ($numAdults + $numChildren);
        }
    }

    // نمایش خلاصه رزرو با استایل‌های چاپ
    echo "<div class='summary'>";
    echo "<style type='text/css' media='print'>";
    echo "  body { font-family: sans-serif; direction: rtl; }";
    echo "  .summary { display: flex; justify-content: flex-end; border: none; background-color: transparent; padding: 0; margin: 0; }";
    echo "  .summary-content { text-align: right; }";
    echo "  h2 { margin-top: 0; }";
    echo "  p { margin-bottom: 5px; }";
    echo "  strong { font-weight: bold; }";
    echo "  button { display: none; } /* مخفی کردن دکمه چاپ در حالت چاپ */";
    echo "</style>";
    echo "<div class='summary-content'>";
    echo "<h2>خلاصه رزرو</h2>";
    echo "<p><strong>نام و نام خانوادگی:</strong> " . $name . "</p>";
    echo "<p><strong>ایمیل:</strong> " . $email . "</p>";
    echo "<p><strong>کشور مقصد:</strong> " . getCountryName($country) . "</p>";
    echo "<p><strong>تعداد شب‌های اقامت:</strong> " . $numNights . "</p>";
    echo "<p><strong>تعداد بزرگسال:</strong> " . $numAdults . "</p>";
    echo "<p><strong>تعداد کودک:</strong> " . $numChildren . "</p>";
    echo "<p><strong>نوع اقامت:</strong> " . getAccommodationName($accommodation) . "</p>";

    if (!empty($options)) {
        echo "<p><strong>خدمات اضافی:</strong> ";
        $selectedOptions = [];
        foreach ($options as $option) {
            $selectedOptions[] = getOptionName($option);
        }
        echo implode(", ", $selectedOptions) . "</p>";
    } else {
        echo "<p><strong>خدمات اضافی:</strong> ندارد</p>";
    }

    echo "<p><strong>قیمت کل تور:</strong> " . number_format($totalPrice) . " تومان</p>";
    echo "<button onclick='window.print()'>چاپ خلاصه رزرو</button>";
    echo "</div>"; // بسته شدن summary-content
    echo "</div>"; // بسته شدن summary
} else {
    echo "درخواست نامعتبر.";
}

// توابع کمکی برای نمایش نام فارسی
function getCountryName($code) {
    $countries = [
        "turkey" => "ترکیه",
        "dubai" => "دبی",
        "malaysia" => "مالزی",
        "thailand" => "تایلند",
    ];
    return $countries[$code];
}

function getAccommodationName($code) {
    $accommodations = [
        "3_star" => "هتل 3 ستاره",
        "4_star" => "هتل 4 ستاره",
        "5_star" => "هتل 5 ستاره",
    ];
    return $accommodations[$code];
}

function getOptionName($code) {
    $options = [
        "transfer" => "ترانسفر فرودگاهی",
        "insurance" => "بیمه مسافرتی",
        "city_tour" => "گشت شهری",
    ];
    return $options[$code];
}

?>
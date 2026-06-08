<?php
require '../vendor/autoload.php';
require '../middleware/auth.php';

use Dompdf\Dompdf;

$user = authenticate();

$sale_id = $_GET['sale_id'] ?? '';

if(!$sale_id){
    echo "Sale ID required";
    exit;
}

// 🔥 FETCH SALE
$sale_res = mysqli_query($conn,"
SELECT * FROM sales WHERE id='$sale_id'
");
$sale = mysqli_fetch_assoc($sale_res);

// 🔥 FETCH ITEMS
$items_res = mysqli_query($conn,"
SELECT si.*, p.name 
FROM sale_items si
JOIN products p ON si.product_id = p.id
WHERE si.sale_id='$sale_id'
");

// 🔥 HTML CONTENT
$html = "
<h2>POS RECEIPT</h2>
<p>Sale ID: {$sale['id']}</p>
<p>Date: {$sale['created_at']}</p>
<hr>

<table border='1' width='100%' cellpadding='5'>
<tr>
<th>Product</th>
<th>Qty</th>
<th>Price</th>
<th>Total</th>
</tr>
";

while($item = mysqli_fetch_assoc($items_res)){
    $html .= "
    <tr>
        <td>{$item['name']}</td>
        <td>{$item['quantity']}</td>
        <td>{$item['price']}</td>
        <td>{$item['total']}</td>
    </tr>
    ";
}

$html .= "
</table>
<hr>

<p>Total: {$sale['total_amount']}</p>
<p>Discount: {$sale['discount']}</p>
<h3>Final: {$sale['final_amount']}</h3>
";

// 🔥 GENERATE PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->render();

// 🔥 OUTPUT
$dompdf->stream("receipt_$sale_id.pdf", ["Attachment"=>false]);
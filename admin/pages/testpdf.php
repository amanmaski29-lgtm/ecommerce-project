<?php
require_once '../../vendor/autoload.php';
require_once '../../dompdf/autoload.inc.php';
include('../api/db.php');
use Dompdf\Dompdf;
$dompdf = new Dompdf();
$html = '<table class="table text-center table-bordered table-light" id="Data">
<h1>Hello Devi!</h1>
<tr>
<td>Name</td>
<td>Address</td>
<td>Product</td>
<td>Price</td>
<td>Amount</td>
<td>Status</td>
<td>Method</td>
</tr>';

$sqlCode = 'SELECT concat(city,",",state,",",country,",",pincode)
AS address,payments.*,products.title,products.price,brands.brand,category.category,
users.fname
FROM payments
LEFT JOIN products ON payments.productid=products.id
LEFT JOIN brands ON products.brand_id=brands.id
LEFT JOIN category ON brands.cat_id=category.id
LEFT JOIN users ON payments.userid=users.id';

$response = $db->query($sqlCode);
  while ($ordersdata = $response->fetch_assoc()) {

    $html .= "<tr>";
    $html .= "<td>".$ordersdata['fname']."</td>";
    $html .= "<td>".$ordersdata['address']."</td>";
    $html .= "<td>".$ordersdata['title']."</td>";
    $html .= "<td>".$ordersdata['price']."</td>";
    $html .= "<td>".$ordersdata['price']*$ordersdata['productqnt']."</td>";
    $html .= "<td>".$ordersdata['productstatus']."</td>";
    $html .= "<td>".$ordersdata['payment_method']."</td>";
    $html .= "</tr>";
}
    $html .="</table>";
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("test.pdf", ["Attachment" => true]);
?>

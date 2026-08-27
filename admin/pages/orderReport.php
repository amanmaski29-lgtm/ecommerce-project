<?php
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="report.Xls"');
header('Cache-Control:max-age=0');
?>

<table class="table text-center table-bordered" id="orderResult">
<tr>
<td>Name</td>
<td>Address</td>
<td>Product</td>
<td>Price</td>
<td>Amount</td>
<td>Staus</td>
<td>Method</td>
</tr>

<?php
include("../api/db.php");
$orders = 'SELECT concat(city,",",state,",",country,",",pincode)
AS address,payments.*,products.title,products.price,brands.brand,category.category,
users.fname
FROM payments
LEFT JOIN products ON payments.productid=products.id
LEFT JOIN brands ON products.brand_id=brands.id
LEFT JOIN category ON brands.cat_id=category.id
LEFT JOIN users ON payments.userid=users.id';
$response = $db->query($orders);
while ($data = $response->fetch_assoc()){
  echo "<tr>";
  echo "<td>".$data['fname']."</td>";
  echo "<td>".$data['address']."</td>";
  echo "<td>".$data['title']."</td>";
  echo "<td>".$data['price']."</td>";
  echo "<td>".$data['price']*$data['productqnt']."</td>";
  echo "<td>".$data['productstatus']."</td>";
  echo "<td>".$data['payment_method']."</td>";
  echo "</tr>";
}
 ?>
</table>

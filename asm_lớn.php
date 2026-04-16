<!DOCTYPE html>

<?php
  $orders = [
    [
      "id" => 1,
      "customer" => "Nguyễn Văn A",
      "total" => 5000000,
      "status" => "pending",
      "quantity" => 4
    ],
    [
      "id" => 2,
      "customer" => "Nguyễn Văn B",
      "total" => 5000000,
      "status" => "shipping",
      "quantity" => 1
    ],
    [
      "id" => 3,
      "customer" => "Nguyễn Văn C",
      "total" => 5000000,
      "status" => "complete",
      "quantity" => 12
    ],
    [
      "id" => 4,
      "customer" => "Nguyễn Văn D",
      "total" => 5000000,
      "status" => "pending",
      "quantity" => 7
    ],
    [
      "id" => 5,
      "customer" => "Nguyễn Văn E",
      "total" => 5000000,
      "status" => "complete",
      "quantity" => 5
    ],
  ];

  $total_orders = count($orders);
  $doanhthu = 0;
  $is_seach = $_SERVER["REQUEST_METHOD"] === "POST";

  if ($is_seach) {
    $query = $_POST["query"];

    $temp_orders = [];
    $temp_lowcase_query = strtolower($query);
    foreach ($orders as $order) {
      $customer = strtolower($order["customer"]);
      $status = strtolower($order["status"]);

      // Phí vận chuyển
      // Nếu $quantity < 3 là 25000
      // Nếu 3 >= $quantity >= 5 là 15000
      // Nếu $quantity >= 5 là 0
      $shipping_fee = (($order["quantity"] < 5) * 15000) + (($order["quantity"] < 3) * 10000);

      $doanhthu += $shipping_fee + $order["total"];

      if (str_contains($customer, $temp_lowcase_query) || str_contains($status, $temp_lowcase_query)) {
        $temp_orders[] = array_merge($order, [
          ["shipping_fee" => $shipping_fee]
        ]);
      }

    }
    $orders = $temp_orders;
  }
?>

<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=1920, initial-scale=1.0">
  <title>Assignment</title>

  <style>
    table tr, td {
      padding: 10px 15px;
    }
  </style>
</head>
<body>
  <form method="post">
    <input type="text" placeholder="Tìm kiếm đơn hàng" name="query">
    <button type="submit">Tìm kiếm</button>
  </form>

  <hr>

  <?php if ($is_seach)  {?>
    <p>Kết quả tìm kiếm của '<?= $query ?>'</p>
  <?php } ?>

  <?php if (count($orders) === 0) { ?>
    <p>Không có đơn hàng nào được tìm thấy</p>
  <?php } else { ?>

  <table border="1">
    <tr>
      <td>ID</td>
      <td>Tên khách hàng</td>
      <td>Giá trị đơn hàng</td>
      <td>Trạng thái</td>
      <td>Số lượng</td>
      <td>Phí vận chuyển</td>
    </tr>

    <?php foreach ($orders as $order) { ?>

    <?php
      $id = $order["id"]; 
      $customer = $order["customer"]; 
      $total = $order["total"]; 
      $status = $order["status"]; 
      $quantity = $order["quantity"];
      $shipping_fee = $order[0]["shipping_fee"];
    ?>

    <tr>
      <td><?= $id ?></td>
      <td><?= $customer ?></td>
      <td><?= number_format($total, 0)  ?> VNĐ</td>
      <td><?= $status ?></td>
      <td><?= $quantity ?></td>
      <td><?= $shipping_fee ?></td>
    </tr>

    <?php } ?>

  </table>

  <hr>

  <h2>Thống kê</h2>
  <p>Tổng số đơn hàng: <?= $total_orders ?></p>
  <p>Doanh thu: <?= number_format($doanhthu) ?> VNĐ</p>

  <?php } ?>
</body>
</html>
<?php
$courses = [
  [
    "id" => 1,
    "name" => "Lập trình Web",
    "price" => 35e5,
    "duration" => 36,
    "students" => 37,
    "category" => "Lập trình",

    "is-max-price" => false,
    "is-max-students" => false,
    "is-max-duration" => false,
  ],
  [
    "id" => 2,
    "name" => "Cơ sở dữ liệu",
    "price" => 25e5,
    "duration" => 40,
    "students" => 36,
    "category" => "Lập trình",

    "is-max-price" => false,
    "is-max-students" => false,
    "is-max-duration" => false,
  ],
  [
    "id" => 3,
    "name" => "Lập trình Mobile",
    "price" => 35e5,
    "duration" => 25,
    "students" => 46,
    "category" => "Lập trình",

    "is-max-price" => false,
    "is-max-students" => false,
    "is-max-duration" => false,
  ],
  [
    "id" => 4,
    "name" => "Tiếng Anh",
    "price" => 2e6,
    "duration" => 40,
    "students" => 46,
    "category" => "Ngôn ngữ",

    "is-max-price" => false,
    "is-max-students" => false,
    "is-max-duration" => false,
  ],
  [
    "id" => 5,
    "name" => "Giáo dục chính trị",
    "price" => 15e5,
    "duration" => 20,
    "students" => 35,
    "category" => "Chính trị",

    "is-max-price" => false,
    "is-max-students" => false,
    "is-max-duration" => false,
  ],
  [
    "id" => 6,
    "name" => "Lập trình Spring",
    "price" => 3e6,
    "duration" => 60,
    "students" => 52,
    "category" => "Lập trình",

    "is-max-price" => false,
    "is-max-students" => false,
    "is-max-duration" => false,
  ],
];

$is_search_request = false;

function get_course_by_id($courses, $id) {
  foreach ($courses as $course) {
    if ($course["id"] === $id) return $course;
  }
  return null;
}

function search($courses, $search) {
  $search_lowcase = mb_strtolower($search);
  
  $arrs = [];

  $max_course_price_id = 1;
  $max_course_students_id = 1;
  $max_course_duration_id = 1;
  
  foreach ($courses as $course) {
    $name = mb_strtolower($course["name"]);
    $is_search_found = str_contains($name, $search_lowcase);
    
    $current_max_course_price = get_course_by_id($courses, $max_course_price_id);
    $current_max_course_students = get_course_by_id($courses, $max_course_students_id);
    $current_max_course_duration = get_course_by_id($courses, $max_course_duration_id);
    
    if ($course["price"] > $current_max_course_price["price"]) {
      $max_course_price_id = $course["id"];
    }
    if ($course["students"] > $current_max_course_students["students"]) {
      $max_course_students_id = $course["id"];
    }
    if ($course["duration"] > $current_max_course_duration["duration"]) {
      $max_course_duration_id = $course["id"];
    }

    if ($is_search_found) $arrs[] = $course;
  }

  return [
    "arr" => $arrs,
    "max-course-price-id" => $max_course_price_id,
    "max-course-students-id" => $max_course_students_id,
    "max-course-duration-id" => $max_course_duration_id,
  ];
}

function ret_str_if($condition, $message) {
  return $condition ? $message."<br>" : "";
}

$data = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $search = trim($_POST["search"]);
  $is_search_request = true;

  $is_search_empty = $search === "";
  if (!$is_search_empty) $data = search($courses, $search);
  else $data = search ($courses, "");
} else $data = search ($courses, "");

$courses = $data["arr"];

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>IDK</title>
  <style>
    th, td {
      padding: 10px 10px;
    }
  </style>
</head>

<body>
  
  <h2>Tìm kiếm khóa học</h2>
  
  <form action="" method="post">
    <input type="text" name="search" placeholder="Tìm kiếm khóa học">
    <button type="submit">Gửi</button>
  </form>
  
  <hr>

  <?php 
    if (!count($courses)) {
      echo "<p>Không tìm thấy kết quả phù hợp!</p>";
    } else {
  ?>

  <p>
    <?= $is_search_request ? (($is_search_empty) ? "Thanh tìm kiếm đang trống!<br>" : "Kết quả của '".$search."'") : "" ?>
  </p>
  
  <table border="1">
    <tr>
      <th>ID</th>
      <th>Tên</th>
      <th>Giá</th>
      <th>Thời lượng</th>
      <th>Số sinh viên</th>
      <th>Danh mục</th>
      <th>Trạng thái</th>
    </tr>
    <?php
    for ($index = 0; $index < count($courses); $index++) {
      $course = $courses[$index];

      $id = $course["id"];
      $name = $course["name"];
      $price = $course["price"];
      $duration = $course["duration"];
      $students = $course["students"];
      $category = $course["category"];

      $is_max_price = $data["max-course-price-id"] === $id;
      $is_max_students = $data["max-course-students-id"] === $id;
      $is_max_duration = $data["max-course-duration-id"] === $id;
    ?>

      <tr>
        <td><?= $id ?></td>
        <td><?= $name ?></td>
        <td><?= number_format($price) ?> VNĐ</td>
        <td><?= $duration ?> Giờ</td>
        <td><?= $students ?></td>
        <td><?= $category ?></td>
        <td>
          <?= ret_str_if($is_max_price, "Học phí cao nhất") ?>
          <?= ret_str_if($is_max_price, "Nhiều học viên nhất") ?>
          <?= ret_str_if($is_max_price, "Thời lượng ngắn nhất") ?>
        </td>
      </tr>

    <?php
    }
    }
    ?>
  </table>

  <hr>
</body>

</html>
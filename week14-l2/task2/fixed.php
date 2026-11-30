<?php
// TODO: your fix goes here
// Output for: "write php to list students with paging"
$conn = mysqli_connect("localhost", "root", "", "school");

$limit = 5;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

$result = mysqli_query($conn, "SELECT * FROM students LIMIT $start, $limit");

echo "<table border='1'>";
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr><td>" . $row['id'] . "</td><td>" . $row['name'] . "</td><td>" . $row['course'] . "</td></tr>";
}
echo "</table>";

$total = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM students"));
$pages = ceil($total / $limit);
for ($i = 1; $i <= $pages; $i++) {
    echo "<a href='?page=$i'>$i</a> ";
}

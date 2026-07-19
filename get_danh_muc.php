<?php
include "connect.php";
if(isset($_GET['linh_vuc_id'])) {
    $linh_vuc_id = (int)$_GET['linh_vuc_id'];
    $query = "SELECT id, ten_danh_muc FROM danh_muc WHERE linh_vuc_id = $linh_vuc_id";
    $result = $ketnoi->query($query);
    
    echo "<option value=''>-- Chọn danh mục --</option>";
    while($row = $result->fetch_assoc()) {
        echo "<option value='".$row['id']."'>".$row['ten_danh_muc']."</option>";
    }
}
?>
<?php
session_start();
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>doc_cookie</title>
<style type="text/css">
body,td,th {
	color: #F00;
}
body {
	background-color: #D5EAFF;
	background-image: url();
}
</style>
</head>

<body>
<p align="center"><font color="#0000CC"></font>
<?php
	if (isset($_COOKIE["khach_hang"]))
	echo "Xin chào khách hàng <b><i>" .$_COOKIE["khach_hang"] . "</b></i><br />";
	else
	echo "Xin chào quý khách!<br />";
	echo "<a href='cookie.php'>Quay về trang thông tin khách hàng!</a><br>"
?>
<table width="398" height="442" border="2" align="center" cellpadding="0" cellspacing="0"> 
  <tr>
    <td height="177" colspan="2" align="center"><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSqns17vfJPfUtgUvOBqpxeC7X2hbBMaG9vIwJU8AamRw&s=10" width="389" height="164" /></td>
  </tr>
  <tr>
    <td width="194" height="140" align="center"><p><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRGT5-gRpUamoCl_M6C5XpQnyhRVjySji7HVnawkT3lAw&s=10" width="185" height="128" /></p>
    <p>HOA ...VNĐ</p></td>
    <td width="196" align="center"><p><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTBjW7BHHcJ3iW6dvLdO9grts4elKKNwhxrcA0IWsPQ_g&s=10" width="188" height="129" /></p>
    <p>HOA...VNĐ</p></td>
  </tr>
  <tr>
    <td align="center"><p><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTRY9baSpCbvOr0HyocGf0Prees1Q3IXw56vL9UYfA4yQ&s=10" width="188" height="106" /></p>
    <p>HOA...VNĐ</p></td>
    <td align="center"><p><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTMX8CkueWgQER8EIMF4gcoZ7wwGV7Tv65KilcuJE53lA&s=10" width="191" height="105" /></p>
    <p>HOA...VNĐ</p></td>
  </tr>
</table>

</body>

</html>
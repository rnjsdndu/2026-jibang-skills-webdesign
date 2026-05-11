<?php 
get('/',function () {
  view('home');
});

get('/sub', function () {
  view('sub');
});

post('/joinBack',function() {
  extract($_POST);
  $sql = DB::fetch("select * from users where id = '$id'");
  if(!$id || !$password || !$name) return move('/', '빈칸을 채워주세요');
  if($sql) return move('/', '이미 가입된 회원입니다.');

  DB::exec("insert into users (id, password, name) value ('$id', '$password', '$name')");
  move('/', '회원가입 성공!');
});

post('/loginBack', function(){
  extract($_POST);
  $sql = DB::fetch("select * from users where id = '$id' and password = '$password'");

  
  if(!$id || !$password) return move('/','빈칸을 채워주세요');

  if(!$sql) return move('/', '아이디 또는 비밀번호가 일치하지 않습니다.');

  if($sql){
    $_SESSION['ss'] = $id;
    move('/', '로그인 성공');
  }
});

get('/logout', function() {
  session_destroy();
  move('/', '로그아웃 되었습니다.');
});

get('/myPage', function() {
  view('myPage');
});

get('/addBook', function() {
  view('addBook');
});

get('/viewRent', function() {
  view('viewRent');
});

post('/addBookBack', function() {
  extract($_POST);
  $img = $_FILES['image']['name'];
  $tmp = $_FILES['image']['tmp_name'];

  if(!$title || !$author || !$publisher || !$date || !$date) return move('/addBook', '빈 칸을 입력해주세요');
  if(!$img) return move('/addBook', '이미지를 등록해주세요');

  DB::exec("insert into book (title, author, publisher, date, price, image) values ('$title', '$author', '$publisher', '$date', '$price', '$img')");
  move_uploaded_file($tmp, "./book/$img");
  move('/addBook', '등록 성공');

});

get('/dataRoom', function() {
  view('dataRoom');
});

post('/rentBack', function() {
  extract($_POST);
  $user = ss();
  $date = date('Y-m-d');
  if(!$user) return move('/dataRoom', '로그인 후 이용해주세요');
  DB::exec("update book set rentState = 'O', rentAt = '$date', rentUserId = '$user' where idx = '$idx'");
  move('/dataRoom', '대출되었습니다');
});

get('/insert', function() {
  view('insert');
});

post('/returnBack', function() {
  extract($_POST);
  DB::exec("update book set rentState = '', rentAt = '', rentUserId = '' where idx = '$idx'");
  move('/myPage', '반납되었습니다.');
});

get('/popupManage', function() {
  view('/popupManage');
});

get('/popupPostIdx', function() {
  view('/popupManage');
});

post('/insertPopup', function() {
  extract($_POST);
  $image = $_FILES['image']['name'];
  $tmp = $_FILES['image']['tmp_name'];
  move_uploaded_file($tmp, "./popup/$image");  
  DB::exec("insert into popup (title, description, image, popupStart, popupEnd) values ('$title', '$description', '$image', '$popupStart', '$popupEnd')");
  move('/popupManage', '등록되었습니다');
});

post('/popupUpdate', function() {
  extract($_POST);

  $file = $_FILES['image'] ?? 0;
  $image = $oldImage;


  if($file && $file['name']) {
    $image = $file['name'];
    move_uploaded_file($file['tmp_name'], "./popup/$image");
  }

  DB::exec("update popup set title = '$title', description = '$description', popupStart = '$popupStart', popupend = '$popupEnd', image = '$image'");
  move('/popupManage', '수정되었습니다.');
});

post('/popupDelete', function() {
  extract($_POST);

  DB::exec("delete from popup where idx = $idx");
  move('/popupManage', '삭제되었습니다');
});

post('/adminReturn', function() {
  extract($_POST);
  DB::exec("update book set rentState = '', rentAt = '', rentUserId = '' where idx = '$idx' and rentUserId = '$rentUserId'");
  move('/viewRent', '반납되었습니다.');
});

get('/readingRoom',function () {

  $reservedData = DB::fetchAll("select * from readingRoom");
  
  view('readingRoom', compact("reservedData"));
});

post('/appointment', function() {
  extract($_POST);
  $seatNum = explode(',', $seat);
  
  if(!$date || !$startTime || !$endTime) return move('/readingRoom', '날짜와 시간을 선택해주세요'); 

  if($startTime >= $endTime) return move('/readingRoom', '종료시간은 시작시간 이후로 선택해야 합니다.');

  foreach($seatNum as $s){
    $sql = DB::fetch("select * from readingroom where date='$date' and seatNum = '$s' and state = 'occupied' and startTime < '$endTime' and endTime > '$startTime' ");
    if($sql) move('/readingRoom', '이미 예약되어 있는 좌석입니다.');
  }

  $user = ss();

  if(!$user) return move('/readingRoom','로그인 후 이용해주세요');
  
  foreach($seatNum as $s){
    DB::exec("insert into readingRoom(date, startTime, endTime, seatNum, state, userID) value ('$date','$startTime','$endTime','$s', 'occupied', '$user')");
    move('/readingRoom', '예약 완료');
  }
});

get('/map',function() {
  view('map');
});

get('/return', function() {
  move('/', '이미 가입된 회원입니다');
});
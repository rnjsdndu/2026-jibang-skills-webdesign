<?php $sql = DB::fetchAll("select * from book where rentUserId != ''"); $date = new DateTimeImmutable(); $today = date('Y-m-d'); $currentTime = date('H:i:s'); ?>

<main id="viewRent">
  <div class="container">
  <div class="mainText">
    <p>USER ACTIVITY</p>
    <h1>대출/열람실 업무조회</h1>
    <div class="flex">
      ---------------- <span></span> ----------------
    </div>
  </div>

  <h1>도서 대출</h1>
  
    <table>
      <tr>
        <th>도서명</th>
        <th>저자명</th>
        <th>출판사</th>
        <th>대출일자</th>
        <th>반납일</th>
        <th>남은기간</th>
        <th>대출자 아이디</th>
        <th></th>
      </tr>
      <?php foreach($sql as $s):?>
        <tr>
          <td><?=$s-> title?></td>
          <td><?= $s->author?></td>
          <td><?=$s -> publisher?></td>
          <td><?= $s -> rentAt ?></td>
          <td><?= $s -> rentAt ? (new DateTime($s -> rentAt))-> modify("+10 days") -> format('Y-m-d') : ''?></td>
          <td>
          <?php 
            $rentDate = new DateTimeImmutable($s -> rentAt);
            $rentAt = $rentDate -> modify('+10 days');
            $diff = date_diff($date, $rentAt);
            echo $s -> rentAt ? $diff -> invert ? -$diff -> days : $diff->days : '' ;
          ?>
        </td>
          <td><?= $s -> rentUserId?></td>
          <td>
            <form action="/adminReturn" method="post">
              <input type="hidden" name="idx" value="<?= $s-> idx?>">
              <input type="hidden" name="rentUserId" value="<?= $s-> rentUserId?>">
              <?php if($rentAt < $date):?>
                <button>반납</button>
              <?php endif;?>
            </form>
  
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>


  <?php
$today = date('Y-m-d');
$currentTime = date('H:i:s');

$read = DB::fetchAll("select * from readingroom where not date <= '$today' and (startTime <= '$currentTime' or endTime >= '$currentTime')");
?>

<div class="container">
  <h1>열람실예약</h1>
  <table>
    <tr>
      <th>좌석번호</th>
      <th>예약일</th>
      <th>시작시간</th>
      <th>종료시간</th>
      <th>예약자 아이디</th>
      <th></th>
    </tr>
      
    <?php if($read):?>
      <?php foreach($read as $r): ?>
        <tr>
          <td><?= $r->seatNum ?></td>
          <td><?= $r->date ?></td>
          <td><?= $r->startTime ?></td>
          <td><?= $r->endTime ?></td>
          <td><?= $r->userID ?></td>
          <td>
            <form action="/cancelReserve" method="post">
              <input type="hidden" name="idx" value="<?= $r->idx ?>">
              <button>취소</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php else:?>
        <tr><td>예약 내역이 없습니다</td></tr>
      <?php endif; ?>
  
  </table>
</div>

</main>
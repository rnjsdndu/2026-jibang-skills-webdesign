<main id="myPage">
  <?php 
    $date = new DateTimeImmutable();
    $user = ss();
    $sql = DB::fetchAll("
    select b.idx ,b.title, b.author, b.date, u.returnBookAt, b.image, b.rentAt
    from book b 
    join users u 
    on u.id = b.rentUserId 
    where rentUserId = '$user'");

    $date = new DateTimeImmutable();
    
    ?>



<div class="container">
  <div class="mainText">
    <p>RENTAL LIST</p>
    <h1>도서대출현황</h1>
    <div class="flex">
      ---------------- <span></span> ----------------
    </div>
  </div>



  <table>
    <tr>
      <th>도서사진</th>
      <th>도서명</th>
      <th>저자명</th>
      <th>대출일자</th>
      <th>반납일</th>
      <th>남은기간</th>
      <th></th>
    </tr>
    <?php foreach($sql as $s):?>
    <?php 
      $rentDate = new DateTimeImmutable($s -> rentAt);
      $rentAt = $rentDate -> modify('+10 days');

      $diff = date_diff($date, $rentAt);
    ?>
    <tr>
      <td><img src="./book/<?= $s -> image?>" alt="bookImage" title="bookImage"></td>
      <td><?= $s -> title?></td>
      <td><?= $s -> author?></td>
      <td><?= $s -> rentAt?></td>
      <td><?= $rentAt -> format('Y-m-d') ?></td>
      <td>
        <?php 
          echo $diff -> invert ? -$diff -> days : $diff->days ;
        ?>
      </td>
      <td>
        <form action="/returnBack" method="post">
          <input type="hidden" name="idx" value="<?= $s -> idx?>">
          <button>반납</button>
        </form>
      </td>
    </tr>
    <?php endforeach;?>
  </table>
</div>
  
<?php $user = ss(); $reading = DB::fetchAll("select * from readingroom where userID = '$user'"); ?>
<div class="container">
  <div class="mainText">
    <p>READINGROOMLIST</p>
    <h1>열람실예약 현황</h1>
    <div class="flex">
      ---------------- <span></span> ----------------
    </div>
  </div>

    <table>
      <tr>
        <th>좌석번호</th>
        <th>예약일</th>
        <th>시작시간</th>
        <th>종료시간</th>
        <th>예약자 아이디</th>
      </tr>
      <?php foreach($reading as $r):?>
      <tr>
        <td><?=$r -> seatNum?></td>
        <td><?=$r -> date?></td>
        <td><?=$r -> startTime?></td>
        <td><?=$r -> endTime?></td>
        <td><?=$r -> userID?></td>
      </tr>
      <?php endforeach;?>
    </table>
</div>


</div>
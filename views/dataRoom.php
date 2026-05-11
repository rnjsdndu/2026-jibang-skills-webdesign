<?php $sql = DB::fetchAll("select * from book"); ?>

<div class="banner">
  <div class="container">
    <h1>DATA ROOM</h1>
  </div>
</div>

<div id="dataRoom">
  <div class="container">
    <div class="mainText">
      <p>DATA ROOM</p>
      <h1>자료실</h1>
      <div class="flex">
        ---------------- <span></span> ----------------
      </div>
    </div>
    <div class="grid">
      <?php foreach($sql as $s):?>
      <form class="book" action="/rentBack" method="post">
        <img src="/book/<?=$s -> image?>" alt="book" title="book">
        <span class="<?= $s -> rentState ? 'renting' : ''?>">  <?= $s -> rentState ? '대여중' : '대여가능'?></span>
        <p> 제목:  <?= $s -> title?></p>
        <p> 작가: <?= $s -> author?></p>
        <p> 출판일: <?= $s -> date?>년</p>
        <p> 가격: <?= number_format($s ->price)?>원</p>
        <p>  <?= $s -> rentAt ? date('Y-m-d') .'~'. (new DateTimeImmutable($s -> rentAt)) -> modify('+10 days') -> format('Y-m-d') : '' ?></p>
        
        <input type="hidden" name="idx" value="<?= $s->idx?>">
        <button class="<?= $s -> rentState ? 'disabled' : ''?>" <?= $s -> rentState ? 'disabled' : ''?>>대출</button>
      </form>
      <?php endforeach; ?>
    </div>
  </div>
</div>

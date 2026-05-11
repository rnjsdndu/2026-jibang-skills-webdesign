<main id="addBook">
  <div class="container">
  <div class="mainText">
    <p>NEW BOOK</p>
    <h1>신규도서등록</h1>
    <div class="flex">
      ---------------- <span></span> ----------------
    </div>
  </div>
    <form action="/addBookBack" method="post" enctype="multipart/form-data" >
      <input type="text" required placeholder="도서명" name="title">
      <input type="text" required placeholder="저자명" name="author">
      <input type="text" required placeholder="출판사" name="publisher">
      <input type="date" id="date1" required placeholder="발행년" name="date">
      <input type="number" required placeholder="가격" name="price">
      <input type="file" name="image" accept=".png,.jpg,.jpeg,image/png,image/jpeg">
      <button>등록하기</button>
    </form>
  </div>
</div>
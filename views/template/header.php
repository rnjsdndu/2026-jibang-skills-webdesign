<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" href="/asset/css/style.css" />
    <link rel="stylesheet" href="/asset/fontawesome/css/all.min.css" />
  </head>
  <body>

        
    <div id="app">

      <div class="background"></div>
      <header>
        <div class="container">
          <a href="/" class="logo">
            <img src="./asset/image/logo.png" alt="" />
          </a>


          <nav>
            <ul class="dropdown">
              <?php if(ss() == 'admin'):?>
              <li><a href="/addBook">신규도서등록</a></li>
              <li><a href="/viewRent" class="long">대출/열람실 업무조회</a></li>
              <li><a href="/popupManage">팝업관리</a></li>
              <?php elseif(ss()):?>
                <li>
                <input type="text" id="one" />
                <label for="one"
                  >도서관소개 <span class="icon fa fa-plus"></span>
                  <span class="icon fa fa-minus"></span
                ></label>
                <ul class="sub">
                  <li><a href="/sub">도서관소개</a></li>
                  <li><a href="/map">도서관현황</a></li>
                </ul>
              </li>
              <li>
                <input type="text" id="two" />
                <label for="two"
                  >도서자료실 <span class="icon fa fa-plus"></span>
                  <span class="icon fa fa-minus"></span
                ></label>
                <ul class="sub">
                  <li><a href="/dataRoom">자료실</a></li>
                  <li><a href="/readingRoom">열람실예약</a></li>
                </ul>
              </li>
              <li>
                <input type="text" id="three" />
                <label for="three"
                  >회원서비스 <span class="icon fa fa-plus"></span>
                  <span class="icon fa fa-minus"></span
                ></label>
                <ul class="sub">
                  <li><a href="/return" class="joinBtn">회원가입</a></li>
                  <li><a href="/myPage">마이페이지</a></li>
                </ul>
              </li>
                  <li><label>도서검색</label> </li>
                  <li><label>도서관리자</label> </li>
              <?php else:?>
              <li class="w">
                <input type="text" id="one" />
                <label for="one"
                  >도서관소개 <span class="icon fa fa-plus"></span>
                  <span class="icon fa fa-minus"></span
                ></label>
                <ul class="sub">
                  <li><a href="/sub">도서관소개</a></li>
                  <li><a href="/map">도서관현황</a></li>
                </ul>
              </li>
              <li>
                <input type="text" id="two" />
                <label for="two"
                  >도서자료실 <span class="icon fa fa-plus"></span>
                  <span class="icon fa fa-minus"></span
                ></label>
                <ul class="sub">
                  <li><a href="/dataRoom">자료실</a></li>
                  <li><a href="/readingRoom">열람실예약</a></li>
                </ul>
              </li>
              <li>
                <input type="text" id="three" />
                <label for="three"
                  >회원서비스 <span class="icon fa fa-plus"></span>
                  <span class="icon fa fa-minus"></span
                ></label>
                <ul class="sub">
                  <li><a href="#" class="joinBtn">회원가입</a></li>
                  <li><a href="/myPage">마이페이지</a></li>
                </ul>
              </li>
              <li><label>도서검색</label> </li>
                <li><label>도서관리자</label> </li>
              <?php endif;?>
            </ul>

            <?php 
            $user = ss();
            $sql = DB::fetch("select * from users where id = '$user'");

          ?>

            <ul class="util">
            <?php if(ss()):?>
            <p><?=$sql -> name?> (<?=$sql -> id?>)</p> 
            <a href='/logout'>로그아웃</a>
            <?php elseif(!ss()):;?>
            <a href="#" class="id1 joinBtn">회원가입</a>
              <label for="loginModal">로그인</label>
            <?php endif;?>
          </ul>

          </nav>
        </div>
      </header>

      <input type="checkbox" id="loginModal"/>

      <form class="loginModal" action="/loginBack" method="post">
        <div class="loginModalContent">
          <div class="loginModal_header">
            <div class="bar">
              <div class="blue"></div>
              <div class="green"></div>
              <div class="red"></div>
              <div class="yellow"></div>
            </div>
            <h1>로그인</h1>
            <label for="loginModal">X</label>
          </div>
          <div class="loginModal_body">
            <div>
              <h2>아이디</h2>
              <input type="text" name="id" placeholder="아이디를 입력해주세요" required />
            </div>
            <div>
              <h2>비밀번호</h2>
              <input
                type="text"
                name="password"
                placeholder="비밀번호를 입력해주세요"
                required
              />
            </div>
          </div>
          <button>Login</button>
        </div>
      </form>


      <form class="joinModal loginModal" action="/joinBack" method="post">
        <div class="loginModalContent">
          <div class="loginModal_header">
            <div class="bar">
              <div class="blue"></div>
              <div class="green"></div>
              <div class="red"></div>
              <div class="yellow"></div>
            </div>
            <h1>회원가입</h1>
            <label class="joinModalCloseBtn" >X</label>
          </div>
          <div class="loginModal_body">
            <div>
              <h2>아이디</h2>
              <input type="text" name="id" placeholder="아이디를 입력해주세요" required />
            </div>
            <div>
              <h2>비밀번호</h2>
              <input
              type="text"
              placeholder="비밀번호를 입력해주세요"
              name="password"
              required
              />
            </div>
            <div>
              <h2>이름</h2>
              <input type="text" name="name" placeholder="이름을 입력해주세요" required />
            </div>
          </div>
          <button>Join</button>
        </div>
      </form>


<script>
    const $joinBtn = document.querySelectorAll('.joinBtn');
    const $joinModalCloseBtn = document.querySelector('.joinModalCloseBtn')

    document.querySelector('.joinModal').style.display = 'none'
    $joinBtn.forEach(btn=>{
  
      btn.addEventListener('click',() =>{
        document.querySelector('.joinModal').style.display = 'flex'
      })
  
      $joinModalCloseBtn.addEventListener('click',() =>{
        document.querySelector('.joinModal').style.display = 'none'
      })
    })

</script>
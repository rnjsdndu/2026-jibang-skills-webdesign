


      <!-- org -->
      <!-- <div class="startPopupBack">
        <div class="startPopup">
          <img src="./images/images (3).png" alt="popupImage" title="popupImage">
          <h3>
            2025년 지방기능경기대회 참가원서 접수 공고사항을 아래 같이 알려드립니다.
          </h3>
          <ul>
            <li>□ 접수기간 : 2025. 1. 13.(월) ～ 1. 24.(금) 18:00 마감 [12일간]</li>
            <li>□ 대상직종 : 웹디자인및개발 등 48개 직종</li>
            <li>□ 접수방법 : 마이스터넷 홈페이지 인터넷 접수</li>
          </ul>
          <div class="startPopupFooter">
            <div class="flex">
              <input type="checkbox" id="todayNot">
              <label for="todayNot">오늘 하루 보지 않기</label>
            </div>
            <label for="startPopup">
              닫기
            </label>
          </div>
        </div>
      </div> -->
        
      
      <?php $date = date('Y-m-d'); $sql = DB::fetchAll("select * from popup");
      foreach($sql as $s):?>
      <div class="startPopupBack <?=($s -> popupStart <= $date) && ($s -> popupEnd >= $date) ? '' : 'none'?>">
        <div class="startPopup">
          <img src="./popup/<?=$s -> image?>" alt="popupImage" title="popupImage">
          <h3>
            <?=$s -> title?>
          </h3>
          <p class="gray">
            <?=$s -> description?>
          </p>
          <div class="startPopupFooter">
            <div class="flex">
              <input type="checkbox" id="todayNot">
              <label for="todayNot">오늘 하루 보지 않기</label>
            </div>
            <label for="startPopup" class="popupCloseBtn">
              닫기
            </label>
          </div>
        </div>
      </div>
      <?php endforeach; ?>

      <div id="visual">
        <div class="container">
          <div class="textSlideBox">
            <ul class="slide">
              <li>
                <div class="slideContent">
                  <h2>Build Mastery</h2>
                  <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Vitae, aliquid corrupti expedita magni aspernatur harum id dicta tempora? Eos, perferendis.</p>
                  <span>ReadMore</span>
                </div>
              </li>
              <li>
                <div class="slideContent">
                  <h2>Train to Excel</h2>
                  <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Architecto nihil cumque, possimus corrupti quis perferendis culpa harum corporis est ea.</p>
                  <span>ReadMore</span>
                </div>
              </li>
              <li>
                <div class="slideContent">
                  <h2>Read. Learn. <br> Achieve.</h2>
                  <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Architecto nihil cumque, possimus corrupti quis perferendis culpa harum corporis est ea.</p>
                  <span>ReadMore</span>
                </div>
              </li>
              <li>
                <div class="slideContent">
                  <h2>Build Mastery</h2>
                  <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Architecto nihil cumque, possimus corrupti quis perferendis culpa harum corporis est ea.</p>
                  <span>ReadMore</span>
                </div>
              </li>
            </ul>
            <div class="prograssbarBox">
              <div class="prograssbar">
                <div>
                  <div class="blue"></div>
                </div>
                <div>
                  <div class="green"></div>
                </div>
                <div>
                  <div class="red"></div>
                </div>
              </div>
            </div>
          </div>

          <div class="imageSlideBox">
            <ul class="slide">
              <li>
                <img
                  src="/asset/image/images (65).jpg"
                  alt="slideImage"
                  title="slideImage"
                />
              </li>
              <li>
                <img
                  src="/asset/image/images (45).jpg"
                  alt="slideImage"
                  title="slideImage"
                />
              </li>
              <li>
                <img
                  src="/asset/image/images (120).jpg"
                  alt="slideImage"
                  title="slideImage"
                />
              </li>
              <li>
                <img
                  src="/asset/image/images (65).jpg"
                  alt="slideImage"
                  title="slideImage"
                />
              </li>
            </ul>
          </div>
        </div>
      </div>

      <div id="favMenu">
        <div class="container">
          <ul>
            <li class="icon1">
              <img class="favIcon" src="./asset/image/book(org).png" alt="도서대출" title="도서대출">
              <p>도서대출</p>
            </li>
            <li class="icon2">
              <span class="favIcon fa fa-undo"></span>
              <p>도서반납</p>
            </li>
            <li class="icon3">
              <span class="favIcon fa fa-chair"></span>
              <p>좌석예약</p>
            </li>
            <li class="icon4">
              <img src="./asset/image/wantBook.png" alt="favIconImage" title="favIconImage" class="favIcon">
              <p>희망도서신청</p>
            </li>
            <li class="icon5">
              <img src="./asset/image/AI.png" alt="favIconImage" title="favIconImage" class="favIcon">
              <p>AI추천도서</p>
            </li>
            <li class="icon6">
              <img src="./asset/image/tablet.png" alt="favIconImage" title="favIconImage" class="favIcon">
              <p>전자도서관</p>
            </li>
          </ul>
        </div>
      </div>

      <div id="notice">
        <div class="mainText">
          <p>notice</p>
          <h1>도서관소식</h1>
          <div class="flex">
            ---------------- <span></span> ----------------
          </div>
        </div>
        <div class="container">
          <input type="radio" name="s" id="normalCon" checked>
          <input type="radio" name="s" id="eventCon">
          <input type="radio" name="s" id="jobCon">

          <div class="noticeCon">
            <div class="buttons">
              <div>
                <label for="normalCon">일반공지</label>
                <label for="eventCon">행사안내</label>
                <label for="jobCon">채용공지</label>
              </div>
              <span class="fa fa-plus"></span>
            </div>


            <div class="normal noticeList">
              <ul>
                <li class="flex"><div class="flex"><span>[일반]</span> <p>더운 여름 힘내요 – 연구정보실 개실 6주년 기념이벤트 당첨자 발표</p></div> <p>2024-08-08</p></li>
                <li class="flex"><div class="flex"><span>[일반]</span> <p>더운 여름 힘내요 – 연구정보실 개실 6주년 기념이벤트</p></div> <p>2024-07-24</p></li>
                <li class="flex"><div class="flex"><span>[일반]</span> <p>연구자를 위한 텍스트 마이닝(심화) 교육생 모집 안내</p></div> <p>2024-07-17</p></li>
                <li class="flex"><div class="flex"><span>[일반]</span> <p>「실감체험관」 전국민 소문내기 이벤트 당첨자 발표</p></div> <p>2024-06-10</p></li>
                <li class="flex"><div class="flex"><span>[일반]</span> <p>디지털인문학과 네트워크 분석 교육생 모집 안내</p></div> <p>2024-05-14</p></li>
                <li class="flex"><div class="flex"><span>[일반]</span> <p>스킬스북도서관 -「청년 디지털 봉사단 ‘잇(IT)다’5기」- 최종 합격자 발표</p></div> <p>2024-05-10</p></li>
              </ul>
            </div>
            
            <div class="event noticeList">
              <ul>
                <li class="flex"><div class="flex"><span>[행사]</span> <p>2024년 제9회 「월간 인문학을 만나다」 강연 안내</p></div> <p>2024-08-08</p></li>
                <li class="flex"><div class="flex"><span>[행사]</span> <p>「스킬스북도서관이 간식박스 쏩니다!」7월 당첨 발표</p></div> <p>2024-08-07</p></li>
                <li class="flex"><div class="flex"><span>[행사]</span> <p>별 헤는 「실감체험관」이벤트</p></div> <p>2024-07-25</p></li>
                <li class="flex"><div class="flex"><span>[행사]</span> <p>2024년 제8회 「월간 인문학을 만나다」 강연 안내</p></div> <p>2024-07-15</p></li>
                <li class="flex"><div class="flex"><span>[행사]</span> <p>스킬스북도서관이 간식박스 쏩니다!</p></div> <p>2024-07-02</p></li>
                <li class="flex"><div class="flex"><span>[행사]</span> <p>2024년 제7회 「월간 인문학을 만나다」 강연 안내</p></div> <p>2024-07-01</p></li>
              </ul>
            </div>

            <div class="job noticeList">
              <ul>
                <li class="flex"><div class="flex"><span>[채용]</span><p>2024년 사서직 공무원 경력경쟁채용 필기시험 정답가안 공개 및 이의제기 안내</p></div> <p>2024-08-03</p></li>
                <li class="flex"><div class="flex"><span>[채용]</span><p>스킬스북도서관 공무직 근로자(미화) 채용 서류전형 합격자 및 면접전형 공고</p></div> <p>2024-08-02</p></li>
                <li class="flex"><div class="flex"><span>[채용]</span><p>2024년도 사서직 공무원 경력경쟁채용 필기시험 일정 ‧ 장소 및 응시자 준수사항 공고</p></div> <p>2024-07-26</p></li>
                <li class="flex"><div class="flex"><span>[채용]</span><p>스킬스북도서관 공무직 근로자(미화) 채용공고(재재공고)</p></div> <p>2024-07-24</p></li>
                <li class="flex"><div class="flex"><span>[채용]</span><p>스킬스북도서관 국가서지과 공무직 근로자 채용 최종 합격자 공고</p></div> <p>2024-07-18</p></li>
                <li class="flex"><div class="flex"><span>[채용]</span><p>스킬스북도서관 국가서지과 기간제 근로자(휴직대체) 채용 최종합격자 공고</p></div> <p>2024-07-16</p></li>
                <li class="flex"><div class="flex"><span>[채용]</span><p>스킬스북도서관 국가서지과 공무직 근로자 채용 서류전형(1차) 합격자 발표 및 면접시험(2차) 계획 공고</p></div> <p>2024-07-05</p></li>
              </ul>
            </div>

          </div>
        </div>
          

          


      </div>

      <div id="program">
        <div class="mainText">
          <p>PROGRAM</p>
          <h1>프로그램</h1>
          <div class="flex">
            ---------------- <span></span> ----------------
          </div>
        </div>
        <div class="container">
          <div class="grid">
            <div class="rel">
              <img src="/asset/프로그램/1.jpg" alt="program" title="program" />
              <label for="programOne" class="text abs">힐링 클래식</label>
            </div>
            <div class="rel">
              <img src="/asset/프로그램/2.png" alt="program" title="program" />
              <label for="programTwo" class="text abs">그림책테라피</label>
            </div>
            <div class="rel">
              <img src="/asset/프로그램/3.jpg" alt="program" title="program" />
              <label for="programThree" class="text abs">뚝딱 한국사</label>
            </div>
            <div class="rel">
              <img src="/asset/프로그램/4.png" alt="program" title="program" />
              <label for="programFour" class="text abs">교육생 모집</label>
            </div>
            <div class="rel">
              <img src="/asset/프로그램/5.jpg" alt="program" title="program" />
              <label for="programFive" class="text abs">명화</label>
            </div>
            <div class="rel">
              <img src="/asset/프로그램/6.jpg" alt="program" title="program" />
              <label for="programSix" class="text abs">문화가 있는 날</label>
            </div>
            <div class="rel">
              <img src="/asset/프로그램/7.jpg" alt="program" title="program" />
              <label for="programSeven" class="text abs">사람을 만나다</label>
            </div>
            <div class="rel">
              <img src="/asset/프로그램/8.jpg" alt="program" title="program" />
              <label for="programEight" class="text abs">방구석 북토크</label>
            </div>
          </div>
        </div>

        <input type="checkbox" name="d" id="programOne" />
        <input type="checkbox" name="d" id="programTwo" />
        <input type="checkbox" name="d" id="programThree" />
        <input type="checkbox" name="d" id="programFour" />
        <input type="checkbox" name="d" id="programFive" />
        <input type="checkbox" name="d" id="programSix" />
        <input type="checkbox" name="d" id="programSeven" />
        <input type="checkbox" name="d" id="programEight" />

        <div class="programModalBack programModal1">
          <div class="programModal">
            <div class="modalImage">
              <img src="/asset/프로그램/1.jpg" alt="program" title="program" />
            </div>
            <div class="bar">
              <div class="blue"></div>
              <div class="green"></div>
              <div class="red"></div>
              <div class="yellow"></div>
            </div>
            <h2 class="modalTitle">
              피아니스트 김미정과
              함께하는
              힐링 클래식
            </h2>
            <div class="modalFooter"><label for="programOne">닫기</label></div>
          </div>
        </div>

        <div class="programModalBack programModal2">
          <div class="programModal">
            <div class="modalImage">
              <img src="/asset/프로그램/2.png" alt="program" title="program" />
            </div>
            <div class="bar">
              <div class="blue"></div>
              <div class="green"></div>
              <div class="red"></div>
              <div class="yellow"></div>
            </div>
            <h2 class="modalTitle">
              도란도란]
              나를 찾아가는
              마음챙김 그림책테라피
            </h2>
            <div class="modalFooter"><label for="programTwo">닫기</label></div>
          </div>
        </div>

        <div class="programModalBack programModal3">
          <div class="programModal">
            <div class="modalImage">
              <img src="/asset/프로그램/3.jpg" alt="program" title="program" />
            </div>
            <div class="bar">
              <div class="blue"></div>
              <div class="green"></div>
              <div class="red"></div>
              <div class="yellow"></div>
            </div>
            <h2 class="modalTitle">
              신흥어울마당작은]2024년 하반기 프로그램
              ' 뚝딱 한국사'
            </h2>
            <div class="modalFooter">
              <label for="programThree">닫기</label>
            </div>
          </div>
        </div>

        <div class="programModalBack programModal4">
          <div class="programModal">
            <div class="modalImage">
              <img src="/asset/프로그램/4.png" alt="program" title="program" />
            </div>
            <div class="bar">
              <div class="blue"></div>
              <div class="green"></div>
              <div class="red"></div>
              <div class="yellow"></div>
            </div>
            <h2 class="modalTitle">
              [수주](성인)마을미디어
              교육생 모집
            </h2>
            <div class="modalFooter"><label for="programFour">닫기</label></div>
          </div>
        </div>

        <div class="programModalBack programModal5">
          <div class="programModal">
            <div class="modalImage">
              <img src="/asset/프로그램/5.jpg" alt="program" title="program" />
            </div>
            <div class="bar">
              <div class="blue"></div>
              <div class="green"></div>
              <div class="red"></div>
              <div class="yellow"></div>
            </div>
            <h2 class="modalTitle">
              나를
              치유하는 명화
            </h2>
            <div class="modalFooter"><label for="programFive">닫기</label></div>
          </div>
        </div>

        <div class="programModalBack programModal6">
          <div class="programModal">
            <div class="modalImage">
              <img src="/asset/프로그램/6.jpg" alt="program" title="program" />
            </div>
            <div class="bar">
              <div class="blue"></div>
              <div class="green"></div>
              <div class="red"></div>
              <div class="yellow"></div>
            </div>
            <h2 class="modalTitle">
              [문화가 있는 날]
              푸른 하늘이
              좋아요!
            </h2>
            <div class="modalFooter"><label for="programSix">닫기</label></div>
          </div>
        </div>

        <div class="programModalBack programModal7">
          <div class="programModal">
            <div class="modalImage">
              <img src="/asset/프로그램/7.jpg" alt="program" title="program" />
            </div>
            <div class="bar">
              <div class="blue"></div>
              <div class="green"></div>
              <div class="red"></div>
              <div class="yellow"></div>
            </div>
            <h2 class="modalTitle">책 속에서사람을 만나다</h2>
            <div class="modalFooter">
              <label for="programSeven">닫기</label>
            </div>
          </div>
        </div>

        <div class="programModalBack programModal8">
          <div class="programModal">
            <div class="modalImage">
              <img src="/asset/프로그램/8.jpg" alt="program" title="program" />
            </div>
            <div class="bar">
              <div class="blue"></div>
              <div class="green"></div>
              <div class="red"></div>
              <div class="yellow"></div>
            </div>
            <h2 class="modalTitle">
              서울 문화의 밤(8월) 행사
              - 국지승 그림책 작가와
              방구석 북토크
            </h2>
            <div class="modalFooter">
              <label for="programEight">닫기</label>
            </div>
          </div>
        </div>
      </div>

      <div id="calendar">
        <div class="mainText">
          <p>SCHEDULE</p>
          <h1>행사 달력</h1>
          <div class="flex">
            ---------------- <span></span> ----------------
          </div>
        </div>
        <div class="container">
          <div class="flex">
            <h1>2026.04</h1>
            <div class="selectDate">
              <select>
                <option value="2025">2025</option>
                <option value="2026" selected>2026</option>
                <option value="2027">2027</option>
              </select>
              <select>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4" selected>4</option>
                <option value="5">5</option>
                <option value="6">6</option>
                <option value="7">7</option>
                <option value="8">8</option>
                <option value="9">9</option>
                <option value="10">10</option>
                <option value="11">11</option>
                <option value="12">12</option>
              </select>
            </div>
          </div>
          <table>
            <thead>
              <tr>
                <th>일</th>
                <th>월</th>
                <th>화</th>
                <th>수</th>
                <th>목</th>
                <th>금</th>
                <th>토</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="gray">29</td>
                <td class="gray">30</td>
                <td class="gray">31</td>
                <td>
                  1
                  <div>
                    <p class="ellipis">전시[책피는숙련도서관] 4월 북큐레이션</p>
                  </div>
                </td>
                <td>2</td>
                <td>
                  3
                  <div>
                    <p class="ellipis">전시[책피는숙련도서관] 4월 북큐레이션</p>
                  </div>
                </td>
                <td>4</td>
              </tr>
              <tr>
                <td>5</td>
                <td>
                  6
                  <div><p class="ellipis">휴관 정기휴관일</p></div>
                </td>
                <td>7</td>
                <td>8</td>
                <td>9</td>
                <td>
                  10
                  <div><p class="ellipis">숙련기술인과의 만남</p></div>
                </td>
                <td>11</td>
              </tr>
              <tr>
                <td>12</td>
                <td>
                  13
                  <div><p class="ellipis">휴관정기휴관일</p></div>
                </td>
                <td>14</td>
                <td>15</td>
                <td>16</td>
                <td>
                  17
                  <div><p class="ellipis">행사 책읽는 숙련광장</p></div>
                  <div><p class="ellipis">행사 기능 책마당</p></div>
                  <div><p class="ellipis">행사 책읽는 숙련기술</p></div>
                  <div>
                    <p class="ellipis">
                      전시 [책피는 숙련기술도서관] 4월 북큐레이션
                    </p>
                  </div>
                </td>
                <td>18</td>
              </tr>
              <tr>
                <td>19</td>
                <td>
                  20
                  <div><p class="ellipis">휴관정기휴관일</p></div>
                </td>
                <td>
                  21
                  <div><p class="ellipis">행사 숙련기술 책마당</p></div>
                  <div><p class="ellipis">행사 책읽는 맑은냇가</p></div>
                  <div><p class="ellipis">행사 책읽는 숙련광장</p></div>
                  <div>
                    <p class="ellipis">
                      전시 [책피는 숙련기술도서관] 4월 북큐레이션
                    </p>
                  </div>
                </td>
                <td>22</td>
                <td>23</td>
                <td>24</td>
                <td>25</td>
              </tr>
              <tr>
                <td>26</td>
                <td>27</td>
                <td>28</td>
                <td>29</td>
                <td>30</td>
                <td class="gray">1</td>
                <td class="gray">2</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div id="recommend">
        <input type="radio" name="d" id="slideOne" checked />
        <input type="radio" name="d" id="slideTwo" />
        <input type="radio" name="d" id="slideThree" />
        <input type="radio" name="d" id="slideFour" />
        <input type="radio" name="d" id="slideFive" />
        <input type="radio" name="d" id="slideSix" />
        <input type="radio" name="d" id="slideSeven" />

        <div class="mainText">
          <p>RECOMMEND BOOK</p>
          <h1>추천 도서</h1>
          <div class="flex">
            ---------------- <span></span> ----------------
          </div>
        </div>

        <div class="container">
            <div class="bookSlide">

              <div class="buttons">

                <div class="flex btn7">
                  <label for="slideSix" class="fa fa-chevron-left"></label>
                  <label for="slideOne" class="fa fa-chevron-right"></label>
                </div>
                <div class="flex btn6">
                  <label for="slideFive" class="fa fa-chevron-left"></label>
                  <label for="slideSeven" class="fa fa-chevron-right"></label>
                </div>
                <div class="flex btn5">
                  <label for="slideFour" class="fa fa-chevron-left"></label>
                  <label for="slideSix" class="fa fa-chevron-right"></label>
                </div>

                <div class="flex btn4">
                  <label for="slideThree" class="fa fa-chevron-left"></label>
                  <label for="slideFive" class="fa fa-chevron-right"></label>
                </div>
                <div class="flex btn3">
                  <label for="slideTwo" class="fa fa-chevron-left"></label>
                  <label for="slideFour" class="fa fa-chevron-right"></label>
                </div>
                <div class="flex btn2">
                  <label for="slideOne" class="fa fa-chevron-left"></label>
                  <label for="slideThree" class="fa fa-chevron-right"></label>
                </div>
                <div class="flex btn1">
                  <label for="slideSeven" class="fa fa-chevron-left"></label>
                  <label for="slideTwo" class="fa fa-chevron-right"></label>
                </div>

              </div>

              <ul class="bookSlideCon">

                
                <li>
                  <img src="/asset/추천도서/추천도서1.jpg" alt="recommendBookImage" title="recommendBookImage"/>
                  <div>
                    <div class="bookInfo">
                      <div class="flex">
                        <div>
                          <p>RECOMMENDATION</p>
                          <div class="flex"><h1>01 <h2 class="gray">/ 07</h2></h1></div>
                        </div>
                      </div>
                      <div>
                        <strong class="bookTitle">나에게 나다움을 주기로 했다 : 나다움을 찾아가는 다섯 가지 마음 습관</strong>
                        <p class="author gray">지은이 : 고정욱</p>
                      </div>
                    </div>
                    <ul>
                      <li class="select"><img src="/asset/추천도서/추천도서1.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서2.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서3.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서4.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서5.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서6.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서7.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                    </ul>
                  </div>
                </li>

                <li>
                  <img src="/asset/추천도서/추천도서2.jpg" alt="recommendBookImage" title="recommendBookImage"/>
                  <div>
                    <div class="bookInfo">
                      <div class="flex">
                        <div>
                          <p>RECOMMENDATION</p>
                          <div class="flex"><h1>02 <h2 class="gray">/ 07</h2></h1></div>
                        </div>
                      </div>
                      <div>
                        <strong class="bookTitle">여름이 반짝</strong>
                        <p class="author gray">지은이 : 김수빈 </p>
                      </div>
                    </div>
                    <ul>
                      <li><img src="/asset/추천도서/추천도서1.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li class="select"><img src="/asset/추천도서/추천도서2.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서3.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서4.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서5.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서6.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서7.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                    </ul>
                  </div>
                </li>

                <li>
                  <img src="/asset/추천도서/추천도서3.jpg" alt="recommendBookImage" title="recommendBookImage"/>
                  <div>
                    <div class="bookInfo">
                      <div class="flex">
                        <div>
                          <p>RECOMMENDATION</p>
                          <div class="flex"><h1>03 <h2 class="gray">/ 07</h2></h1></div>
                        </div>
                      </div>
                      <div>
                        <strong class="bookTitle">사랑 한 꼬집을 넣으면</strong>
                        <p class="author gray">지은이 : 배리 팀스</p>
                      </div>
                    </div>
                    <ul>
                      <li><img src="/asset/추천도서/추천도서1.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서2.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li class="select"><img src="/asset/추천도서/추천도서3.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서4.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서5.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서6.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서7.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                    </ul>
                  </div>
                </li>

                <li>
                  <img src="/asset/추천도서/추천도서4.jpg" alt="recommendBookImage" title="recommendBookImage"/>
                  <div>
                    <div class="bookInfo">
                      <div class="flex">
                        <div>
                          <p>RECOMMENDATION</p>
                          <div class="flex"><h1>04 <h2 class="gray">/ 07</h2></h1></div>
                        </div>
                      </div>
                      <div>
                        <strong class="bookTitle">정말 정말 소리 지르고 싶어!</strong>
                        <p class="author gray">지은이 : 사이먼 필립</p>
                      </div>
                    </div>
                    <ul>
                      <li><img src="/asset/추천도서/추천도서1.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서2.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서3.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li class="select"><img src="/asset/추천도서/추천도서4.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서5.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서6.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서7.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                    </ul>
                  </div>
                </li>

                <li>
                  <img src="/asset/추천도서/추천도서5.jpg" alt="recommendBookImage" title="recommendBookImage"/>
                  <div>
                    <div class="bookInfo">
                      <div class="flex">
                        <div>
                          <p>RECOMMENDATION</p>
                          <div class="flex"><h1>05 <h2 class="gray">/ 07</h2></h1></div>
                        </div>
                      </div>
                      <div>
                        <strong class="bookTitle">힐빌리의 노래 : 위기의 가정과 문화에 대한 회고</strong>
                        <p class="author gray">지은이 : J.D 밴스</p>
                      </div>
                    </div>
                    <ul>
                      <li><img src="/asset/추천도서/추천도서1.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서2.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서3.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서4.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li class="select"><img src="/asset/추천도서/추천도서5.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서6.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서7.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                    </ul>
                  </div>
                </li>

                <li>
                  <img src="/asset/추천도서/추천도서6.jpg" alt="recommendBookImage" title="recommendBookImage"/>
                  <div>
                    <div class="bookInfo">
                      <div class="flex">
                        <div>
                          <p>RECOMMENDATION</p>
                          <div class="flex"><h1>06 <h2 class="gray">/ 07</h2></h1></div>
                        </div>
                      </div>
                      <div>
                        <strong class="bookTitle">(허영만의) 커피 한잔 할까요?</strong>
                        <p class="author gray">지은이 : 허영만</p>
                      </div>
                    </div>
                    <ul>
                      <li><img src="/asset/추천도서/추천도서1.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서2.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서3.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서4.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서5.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li class="select"><img src="/asset/추천도서/추천도서6.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서7.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                    </ul>
                  </div>
                </li>

                <li>
                  <img src="/asset/추천도서/추천도서7.jpg" alt="recommendBookImage" title="recommendBookImage"/>
                  <div>
                    <div class="bookInfo">
                      <div class="flex">
                        <div>
                          <p>RECOMMENDATION</p>
                          <div class="flex"><h1>07 <h2 class="gray">/ 07</h2></h1></div>
                        </div>
                      </div>
                      <div>
                        <strong class="bookTitle">두더지의 여름: 김상근 그림책</strong>
                        <p class="author gray">지은이 : 김상근</p>
                      </div>
                    </div>
                    <ul>
                      <li><img src="/asset/추천도서/추천도서1.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서2.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서3.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서4.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서5.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li><img src="/asset/추천도서/추천도서6.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                      <li class="select"><img src="/asset/추천도서/추천도서7.jpg" alt="recommendBookImage" title="recommendBookImage"/></li>
                    </ul>
                  </div>
                </li>
                <div class="block"></div>

              </ul>
            </div>

        </div>
      </div>

<script>
  const $popupCloseBtn = document.querySelectorAll('.popupCloseBtn');
  $popupCloseBtn.forEach(btn=>{
    btn.addEventListener("click", (e)=>{
      e.target.parentNode.parentNode.parentNode.remove()
    })
  })
</script>
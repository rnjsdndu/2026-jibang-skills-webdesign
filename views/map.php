<div id="map">
    <div class="container">
        <div class="mainText">
            <p>LIBRARY CURRENT STATUS</p>
            <h1>도서관현황</h1>
            <div class="flex">
              ---------------- <span></span> ----------------
            </div>
        </div>
        <div id="mapContainer">
        </div>
        
        <div class="controls">
                <input type="text" id="searchInput" placeholder="도서관명 검색">
                <select id="sortSelect">
                    <option value="">시도명 오름차순</option>
                    <option value="desc">자료수(도서) 내림차순</option>
                    <option value="asc">자료수(도서) 오름차순</option>
                </select>
            </div>
            <table id="lib-table">
                <thead><tr>
                    <th>시도명</th><th>도서관명</th><th>시군구명</th><th>도서관유형</th>
                    <th>휴관일</th><th>평일운영시작시각</th><th>평일운영종료시각</th>
                    <th>열람좌석수</th><th>자료수(도서)</th><th>대출가능권수</th>
                    <th>대출가능일수</th><th>소재지도로명주소</th>
                </tr></thead>
                <tbody></tbody>
            </table>
        <div class="tooltip">
        
        </div>
    </div>
</div>

<script src="./asset/js/map.js" type="module"></script>
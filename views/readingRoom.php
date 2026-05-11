<main id="readingRoome">
  <div class="container grid">
      <div class="seat">1</div>
      <div class="seat">2</div>
      <div class="seat">3</div>
      <div class="seat">4</div>
      <div class="seat">5</div>
      <div class="seat">6</div>
      <div class="seat">7</div>
      <div class="seat">8</div>
      <div class="seat">9</div>
      <div class="seat">10</div>
      <div class="seat">11</div>
      <div class="seat">12</div>
      <div class="seat">13</div>
      <div class="seat">14</div>
      <div class="seat">15</div>
      <div class="seat">16</div>
      <div class="seat">17</div>
      <div class="seat">18</div>
      <div class="seat">19</div>
      <div class="seat">20</div>
      <div class="seat">21</div>
      <div class="seat">22</div>
      <div class="seat">23</div>
      <div class="seat">24</div>
      <div class="seat">25</div>
      <div class="seat">26</div>
      <div class="seat">27</div>
      <div class="seat">28</div>
      <div class="seat">29</div>
      <div class="seat">30</div>
      <div class="seat">31</div>
      <div class="seat">32</div>
      <div class="seat">33</div>
      <div class="seat">34</div>
      <div class="seat">35</div>
      <div class="seat">36</div>
      <div class="seat">37</div>
      <div class="seat">38</div>
      <div class="seat">39</div>
      <div class="seat">40</div>
      <div class="seat">41</div>
      <div class="seat">42</div>
      <div class="seat">43</div>
      <div class="seat">44</div>
      <div class="seat">45</div>
      <div class="seat">46</div>
      <div class="seat">47</div>
      <div class="seat">48</div>
      <div class="seat">49</div>
      <div class="seat">50</div>
      <div class="seat">51</div>
      <div class="seat">52</div>
      <div class="seat">53</div>
      <div class="seat">54</div>
      <div class="seat">55</div>
      <div class="seat">56</div>
      <div class="seat">57</div>
      <div class="seat">58</div>
      <div class="seat">59</div>
      <div class="seat">60</div>
      <div class="seat">61</div>
      <div class="seat">62</div>
      <div class="seat">63</div>
      <div class="seat">64</div>
      <div class="seat">65</div>
      <div class="seat">66</div>
      <div class="seat">67</div>
      <div class="seat">68</div>
      <div class="seat">69</div>
      <div class="seat">70</div>
      <div class="seat">71</div>
      <div class="seat">72</div>
      <div class="seat">73</div>
      <div class="seat">74</div>
      <div class="seat">75</div>
  </div>
</main>

<script>
  let maxSelect = 4;
  let state = false;
  let selected = new Set();

  function render() {
    seats.forEach((seat, i) =>{
      seat.classList.toggle("select", seleted.has(i+1));
    })
  }

  seats.forEach(seat =>{
    seat.addEventListener('mousedown', ()=>{
      state = true; //마우스가 드래그중
      const id = Number(seat.textContent) //seat DIV에 적힌 자리 번호 텍스트를 형변환.
      //seleted 배열에 드래그중인 id가 있는지 확인 ? 있다면 지우고 : id가 없고 배열 속 요소들이 maxSelect보다 적다면 seleted에 해당 id를 추가.
      selected.has(id) ? selected.delete(id) : selected.size < maxSelect && seleted.add(id)

      console.log(seleted ?? 'false')
    })
  })

</script>
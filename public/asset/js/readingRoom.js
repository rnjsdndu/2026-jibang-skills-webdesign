const $ = e => document.querySelector(e)
const $$ = e => [...document.querySelectorAll(e)]

const max_select = 4;
const reservedSeats = []
const selected = new Set();

const seatBox = document.querySelector('.seatBox')

const seats = document.querySelectorAll('.seat')
const field = document.querySelector('#field')
const hiddenZone = document.querySelector('.hiddenZone')

const $tooltip = document.querySelector('.tooltipZone');
const li = [...document.querySelectorAll('.dataZone li')];

let dragging = false;
let hover = false;
let dragMode = 'add'
function render() {
  const arr = [...selected]

  seats.forEach(e=>{
    const num = Number(e.textContent)

    e.classList.toggle('selected', selected.has(num))
    e.classList.toggle('occupied', reservedSeats.includes(num))
  })
}

function selectSeat(num) {
  if(selected.has(num) || selected.size >= max_select) return;
  selected.add(num);

  hiddenZone.innerHTML = `
    <input type="hidden" value="${[...selected]}" name="seat">
  `
}

function unselectSeat(num) {
  selected.delete(num)
  hiddenZone.innerHTML = `
    <input type="hidden" value="${[...selected]}" name="seat">
  `
}

function renderTooltip(num) {
  const tooltipCon = li.filter(e => e.dataset.seatNum == num)

  if (tooltipCon.length === 0) {
    $tooltip.innerHTML = ''
    $tooltip.style.display = 'none'
    return
  }

  $tooltip.style.display = hover ? 'block' : 'none'
  $tooltip.innerHTML = ''

  tooltipCon.forEach(e => {
    $tooltip.innerHTML += e.outerHTML
  })
}

seats.forEach(seat => {
  seat.addEventListener('mouseenter',(e) =>{
    hover = true
    const num = Number(seat.textContent);
    
    renderTooltip(num)

    $tooltip.style.transform = `translate(${seat.getBoundingClientRect().left - 250}px,${seat.getBoundingClientRect().bottom - 550}px)`
    $tooltip.style.pointerEvents = 'none'
    $tooltip.style.backgroundColor = 'white'
    $tooltip.style.width = '300px'

    if(selected.size >= max_select) return;
    if(!dragging) return;


    if(reservedSeats.includes(num)) return;

    if(dragMode === 'add') selectSeat(num);
    else unselectSeat(num)

    render();
    if(selected.size >= 0) field.classList.remove('none')
    if(selected.size <= 0) field.classList.add('none')
    })

})

seatBox.addEventListener('mousedown',(e)=>{
  const seat = e.target.closest('.seat')
  if(!seat) return;
  
  const num = Number(seat.textContent)
  if(reservedSeats.includes(num)) return;
  
  dragging = true;
  dragMode = selected.has(num) ? 'remove' : 'add'

  if(dragMode === 'add') selectSeat(num);
  else unselectSeat(num)
  render();
  if(selected.size >= 0) field.classList.remove('none')
  if(selected.size <= 0) field.classList.add('none')
})

seatBox.addEventListener('mouseleave',()=>{
  dragging = false;
  hover = false
  renderTooltip()
})

seatBox.addEventListener('mouseup',()=>{
  dragging = false;
})


render();


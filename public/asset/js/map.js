const $ = e => document.querySelector(e)
const $$ = e => [...document.querySelectorAll(e)]
const createElement = (element, attrs = {}) => Object.assign(document.createElement(element), attrs)
const createSvgElement = (element, attrs ={}) => {
    const el = document.createElementNS("http://www.w3.org/2000/svg", element)
    Object.entries(attrs).forEach((k,v) => el.setAttribute(k,v))
    return el;
}

const mapContainer = $('#mapContainer')
const libs = await fetch('./도서관현황.json').then(res => res.json(0))

const libStats = libs.reduce((acc, lib) => {
    acc[lib["시도명"]] ??= {libCount: 0, bookCount: 0, seatCount:0}
    acc[lib["시도명"]].libCount += 1
    acc[lib["시도명"]].bookCount += +lib["자료수(도서)"]
    acc[lib["시도명"]].seatCount += +lib["열람좌석수"]
    return acc;
}, {})

const nameMap = {
    서울특별시: "서울",
    인천광역시: "인천",
    부산광역시: "부산",
    광주광역시: "광주",
    대구광역시: "대구",
    대전광역시: "대전",
    울산광역시: "울산",
    전라남도: "전남",
    전라북도: "전북",
    충청남도: "충남",
    충청북도: "충북",
    경상남도: "경남",
    경상북도: "경북",
    제주특별자치도: "제주",
    세종특별자치시: "세종",
    강원특별자치도: "강원",
    경기도: "경기",
}

const statsValue = Object.values(libStats)
const statsKeys = ["libCount", "bookCount", "seatCount"]
const minMax = {};

for(const key of statsKeys) {
    const value = statsValue.map((e) => e[key])
    minMax = {min:Math.min(...value), max: Math.max(...value)}
}

const percent = (value,key) =>{
    const {min,max} = minMax[key]
    return min === max ? 0 : ((value - min) / (max - min)) * 100
}

const posOffset = {
    충청북도: {}
}

const barLabel = {
    libCount : "도서관수",
    bookCount : "자료수(도서)",
    seatCount : "열람좌석수",
}

const barColor = {
    libCount : "blue",
    bookCount : "red",
    seatCount : "green",
}

const tooltip = $('.tooltip')

function render() {
    const svg = $('svg')
    svg.setAttribute('width', '550')
    svg.setAttribute('height', '880')
    
    const barWidth = 4
    const barMaxHeight = 30
    const barGap = 1
    const barGroupWidth = statsKeys.length * (barWidth + barGap)

    $$('path[title]').forEach(path => {
        const row = path.getAttribure('title')
        const title = nameMap[row] ?? row
        if(!title) return;
        const bbox = path.getBBox();
        const offset = posOffset[row] || {dx:0, dy:0}
        const cx = bbox.x + bbox.width / 2 + offset.dx
        const cy = bbox.y + bbox.height / 2 + offset.dy

        const stats = libStats[key]
        if(stats) {
            const g = createSvgElement('g', {cursor:"pointer"})
            statsKeys.forEach((key,i) => {
                const pct = percent(stats[key], key)
                const h = Math.max((pct / 100) * (barWidth + barGap), 1)
                const bar = createSvgElement('rect', {
                    x,
                    y,
                    width:barWidth,
                    height:h,
                    fill:barColor[key],
                    rx:1
                }) 
                g.appendChild(bar)
            })
        }

        const tipLines = statsKeys.map((key) => `${barLabel[key]} : ${stats[key].toLocaleString()}`)
        const tipText = `[${title}]\n${tipLines.join("\n")}`
    })
}
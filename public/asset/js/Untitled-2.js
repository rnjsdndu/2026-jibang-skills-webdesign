const $ = e => document.querySelector(e)
const $$ = e => [...document.querySelectorAll(e)]
const createElement = (element, attrs={}) => Object.assign(document.createElement(element), attrs)
const createSvgElement = (element, attrs={}) => {
  const el = document.createElementNS("http://www.w3.org/2000/svg",element);
  Object.entries(attrs).forEach(([k,v]) => el.setAttribute(k,v))
  return el;
}

const mapContainer = $('#mapContainer')
const libs = await fetch('./도서관현황.json').then(res => res.json(0))

const libStats = libs.reduce((acc, lib) => {
  acc[lib["시도명"]] ??= {libCount: 0, bookCount:0, seatCount:0}
  acc[lib["시도명"]].libCount += 1
  acc[lib["시도명"]].bookCount += +lib["자료수(도서)"]
  acc[lib["시도명"]].seatCount += +lib["열람좌석수"]
  return acc;
},{})

const mapName = {
  서욽특별시: "서욽",
  대구광역시: "대구",
  대전광역시: "대전",
  울산광역시: "울산",
  부산광역시: "부산",
  인천광역시: "인천",
  광주광역시: "광주",
  전라남도: "전남",
  전라북도: "전북",
  경상남도: "경남",
  경상북도: "경북",
  충청북도: "충북",
  충청남도: "충남",
  제주특별자치도: "제주",
  세종특별자치시: "세종",
  강원특별자치도: "강원",
  경기도: "경기",
}

const statValues = Object.values(libStats)
const statKeys = ["libCount", "bookCount", "seatCount"]
const minMax = {};

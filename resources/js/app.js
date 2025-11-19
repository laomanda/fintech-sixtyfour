// resources/js/app.js
import './bootstrap'
import 'aos/dist/aos.css'
import 'swiper/css'
import 'swiper/css/pagination'
import 'swiper/css/navigation'

import Alpine from 'alpinejs'
import AOS from 'aos'

window.Alpine = Alpine
window.AOS = AOS

// optional, tapi kepake nanti
import Swal from 'sweetalert2'
window.Swal = Swal

import { Swiper, Pagination, Navigation } from 'swiper'
Swiper.use([Pagination, Navigation])
window.Swiper = Swiper

import Chart from 'chart.js/auto'
window.Chart = Chart

Alpine.start()
AOS.init({
  duration: 500,
  once: true,
})

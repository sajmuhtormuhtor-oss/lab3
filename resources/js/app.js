import $ from 'jquery';
import * as bootstrap from 'bootstrap';

window.$ = window.jQuery = $;
window.bootstrap = bootstrap;

console.log('Bootstrap', bootstrap.Tooltip.VERSION, '| jQuery', $.fn.jquery);
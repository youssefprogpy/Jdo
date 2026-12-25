import { Controller } from '@hotwired/stimulus';

/*
 * This is an example Stimulus controller!
 *
 * Any element with a data-controller="hello" attribute will cause
 * this controller to be executed. The name "hello" comes from the filename:
 * hello_controller.js -> "hello"
 *
 * Delete this file or adapt it for your use!
 * this is what was craeted by default by symfony before I edited for flash functionality since it's crucial I decided to keep it as note
 */
export default class extends Controller {
    connect() {
        setTimeout(()=>{
            this.element.style.transition = 'opacity 0.5s ease';
            this.element.style.opacity = '0';
        },2000);
    }
}

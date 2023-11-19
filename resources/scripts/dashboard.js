import 'tw-elements/dist/js/tw-elements.es.min.js'
import { selectable, } from './modules/tw-elements.js'

// Initialization for ES Users
import {
	Tab,
	Dropdown,
	Select,
  	Collapse,
  	initTE,
	Datepicker,
	Input,
	Sidenav,
	Ripple,
} from "tw-elements";

document.addEventListener('livewire:init', () => {
    // Runs after Livewire is loaded but before it's initialized
    initTE({ Tab, Dropdown,Sidenav, Datepicker, Input, Select, Collapse, Ripple, });
	
	selectable()
})


document.addEventListener('livewire:update', function () {
	console.log('update ')
	initTE({ Tab, Sidenav, Datepicker, Input, Select, Collapse });
	
	selectable()
});

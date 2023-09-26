import 'tw-elements/dist/js/tw-elements.es.min.js'

// Initialization for ES Users
import {
	Tab,
	Select,
  	Collapse,
  	initTE,
	Datepicker,
	Input,
	Sidenav,
} from "tw-elements";

document.addEventListener('livewire:init', () => {
    // Runs after Livewire is loaded but before it's initialized
    initTE({ Tab, Sidenav, Datepicker, Input, Select, Collapse });
})


document.addEventListener('livewire:update', function () {
	console.log('update ')
	initTE({ Tab, Sidenav, Datepicker, Input, Select, Collapse });
});
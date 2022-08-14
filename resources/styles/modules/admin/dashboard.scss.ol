.dashboard-page {
	.navbar-brand {
		position: fixed;
		width: 12%;
		z-index: 10;
	}

	.jumbotron {
		overflow: visible;
	}
}

.dashboard {
	.sidebar {
		padding-top: 0;
		position: relative;
		top: 0;

		&:before {
			background-color: var( --#{ $prefix }gray-600 );
		}

		&:before {
		    content: "";
		    height: 200vh;
		    position: absolute;
		    width: unset;
		    top: -100vh;
		    bottom: -100vh;
		    left: -100vw;
		    right: 0;
		    //z-index: -1;
		}

		ul {
			list-style: none;
			position: fixed;
			margin-left: 0;
			padding: 0;
		}

		.nav-item:first-child {
			.nav-link {
				//margin-top: -.5rem;
			}
		}

		.nav-link {
			//padding-right: 0;
			line-height: 2rem;
			margin-bottom: 1.5rem;
			padding: 0 0 0rem 2.5rem;
			position: relative;

			&:before {
				@include centerer();
				background-color: var( --#{ $prefix }gray-300 );
				border-radius: 50%;
				content: "";
				display: inline-block;
				height: 1.5rem;
				left: 0.75rem;
				width: 1.5rem;
			}

			&.active:before {
				background-color: var( --#{ $prefix }primary );
			}
		}

		.name {
			font-size: 0.9rem;
			margin-top: -#{ $jumbotron-padding-y/1.5 };
			padding-bottom: calc(#{ $jumbotron-padding-y/1.5 } - 1rem );
		}
	}

	.tab-content {
		//background: red;

		.fade:not(.show) {
			height: 0;
		}
	}
}
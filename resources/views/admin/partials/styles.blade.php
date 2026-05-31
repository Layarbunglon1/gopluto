
<link rel="stylesheet" href="{{asset('assets/admin/css/all.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/admin/css/fontawesome-iconpicker.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/admin/css/dropzone.css')}}">
<link rel="stylesheet" href="{{asset('assets/admin/css/bootstrap.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/admin/css/bootstrap-tagsinput.css')}}">
<link rel="stylesheet" href="{{asset('assets/admin/css/bootstrap-datepicker.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/front/css/jquery-ui.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/admin/css/jquery.timepicker.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/admin/css/select2.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/admin/css/atlantis.css')}}">
<link rel="stylesheet" href="{{asset('assets/admin/css/custom.css')}}">
@if(request()->cookie('admin-theme') == 'dark')
<link rel="stylesheet" href="{{asset('assets/admin/css/dark.css')}}">
@endif

<style>
@media (max-width: 991.98px) {
	html,
	body,
	.wrapper,
	.main-panel,
	.content,
	.page-inner {
		max-width: 100%;
		overflow-x: hidden;
	}

	.main-header,
	.main-header .logo-header,
	.main-header .navbar-header,
	.main-header .navbar-header .container-fluid {
		height: auto;
		min-height: 0;
	}

	.main-header .logo-header {
		width: 100%;
		padding: 12px;
		gap: 10px;
		align-items: center;
	}

	.main-header .logo-header .logo {
		max-width: calc(100% - 120px);
	}

	.main-header .logo-header .logo img {
		max-width: 160px;
		height: auto;
	}

	.main-header .nav-toggle,
	.main-header .navbar-toggler,
	.main-header .topbar-toggler {
		margin-left: 0;
	}

	.main-header .navbar-header .container-fluid {
		padding: 12px;
	}

	.main-header .navbar-nav.topbar-nav {
		width: 100%;
		margin-left: 0 !important;
		align-items: stretch !important;
		justify-content: flex-end;
		flex-wrap: wrap;
		gap: 12px;
	}

	.main-header .navbar-nav.topbar-nav > * {
		margin-right: 0 !important;
	}

	#adminThemeForm,
	#adminThemeForm .form-group,
	#adminThemeForm .selectgroup {
		width: 100%;
	}

	#adminThemeForm .selectgroup {
		justify-content: flex-end;
	}

	.main-header .dropdown-menu {
		right: 0;
		left: auto;
		min-width: 220px;
		max-width: calc(100vw - 24px);
	}

	.sidebar .sidebar-content,
	.sidebar .nav-item a,
	.sidebar .nav-collapse li a,
	.sidebar .user .info a,
	.sidebar .user .info span,
	.sidebar .user .info .user-level,
	.sidebar .nav-item p,
	.sidebar .sub-item {
		white-space: normal;
		word-break: break-word;
	}

	.page-inner {
		padding: 16px 12px;
	}

	.page-header {
		display: flex;
		flex-direction: column;
		align-items: flex-start;
		gap: 10px;
	}

	.page-title {
		margin-bottom: 0;
	}

	.breadcrumbs {
		width: 100%;
		flex-wrap: wrap;
		gap: 6px;
		line-height: 1.4;
	}

	.card {
		margin-bottom: 16px;
	}

	.card-header,
	.card-body,
	.card-footer {
		padding-left: 14px;
		padding-right: 14px;
	}

	.card-header {
		display: flex;
		flex-direction: column;
		align-items: stretch;
		gap: 12px;
	}

	.card-header .btn,
	.card-header .btn.float-right,
	.card-header .d-inline-block,
	.card-header .card-title {
		width: 100%;
	}

	.card-header .btn.float-right {
		float: none !important;
	}

	.card .row {
		row-gap: 12px;
	}

	.table-responsive {
		overflow-x: auto;
		-webkit-overflow-scrolling: touch;
	}

	.table-responsive .table,
	table.dataTable {
		display: table;
		min-width: 640px;
	}

	.modal-dialog {
		margin: 0.75rem;
		max-width: calc(100vw - 1.5rem);
	}

	.btn-group,
	.form-inline,
	.input-group {
		flex-wrap: wrap;
	}

	.form-control,
	.select2,
	.select2-container,
	.bootstrap-tagsinput {
		width: 100% !important;
		max-width: 100%;
	}
}

@media (max-width: 575.98px) {
	.main-header .logo-header {
		padding: 10px 12px;
	}

	.main-header .logo-header .logo {
		max-width: calc(100% - 104px);
	}

	.main-header .navbar-nav.topbar-nav {
		justify-content: stretch;
	}

	#adminThemeForm .selectgroup {
		justify-content: stretch;
	}

	#adminThemeForm .selectgroup-item {
		flex: 1 1 0;
	}

	.main-header .dropdown-menu {
		left: 12px !important;
		right: 12px !important;
		min-width: 0;
	}

	.page-inner {
		padding: 14px 10px;
	}

	.page-title {
		font-size: 1.2rem;
	}

	.card-header,
	.card-body,
	.card-footer {
		padding-left: 12px;
		padding-right: 12px;
	}

	.table-responsive .table,
	table.dataTable {
		min-width: 560px;
	}
}
</style>

@yield('styles')

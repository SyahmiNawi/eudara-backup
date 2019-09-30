<div class="sidebar" data-color="danger" data-background-color="white" data-image="">
  	<div class="logo">
	    <a href="#" class="simple-text logo-normal">
	      	Sistem <span style="text-transform:lowercase;">e</span>Udara
	    </a>
	</div>
	<div class="sidebar-wrapper">
	    <ul class="nav">
	    	@permission('dashboard')
			<li class="nav-item">
				<a class="nav-link" href="{{ route('dashboard.index') }}">
				 	<i class="material-icons">dashboard</i>
				  	<p>Terkini</p>
				</a>
			</li>
			@endpermission
			@permission('create_permohonan')
	      	<li class="nav-item">
	        	<a class="nav-link" href="{{ route('permohonan.create') }}">
	          		<i class="material-icons">flight_takeoff</i>
	          	<p>Permohonan Pesawat</p>
	        </a>
	      	</li>
	      	@endpermission
			@permission('papar_permohonan')
	      	<li class="nav-item">
	        	<a class="nav-link" href="{{ route('permohonan.index') }}">
	          		<i class="material-icons">flight_takeoff</i>
		          	<p>Permohonan</p>
		        </a>
	      	</li>
	      	@endpermission
			@permission('papar_penugasan')
	      	<li class="nav-item">
	        	<a class="nav-link" href="{{ route('penugasan_pesawat.index')}}">
	          		<i class="material-icons">content_paste</i>
	          		<p>Penugasan Pesawat</p>
	        	</a>
	      	</li>
	      	@endpermission
			@permission('papar_brief')
	      	<li class="nav-item">
	        	<a class="nav-link" href="{{ route('mission_brief.index') }}">
	          		<i class="material-icons">assignment</i>
	          		<p>Mission Brief</p>
	        	</a>
	      	</li>
	      	@endpermission
	      	<li class="nav-item">
	        	<a class="nav-link" href="{{ route('maklumbalas.index') }}">
	          		<i class="material-icons">question_answer</i>
	          		<p>Maklumbalas</p>
	        	</a>
	      	</li>
	      	<li class="nav-item">
	        	<a class="nav-link collapsed" data-toggle="collapse" href="#laporan-operasi" aria-expanded="false">
	          		<i class="material-icons">assessment</i>
	          		<p>Laporan Operasi <b class="caret"></b></p>
	        	</a>
	        	<div class="collapse ml-4" id="laporan-operasi" style="">
	          		<ul class="nav">
	            		<li class="nav-item">
	              			<a class="nav-link" href="./senarai-laporan-operasi-udara.php">
	                			<span class="sidebar-normal"><i class="material-icons">wb_cloudy</i> Udara </span>
	              			</a>
	            		</li>
		            	{{-- <li class="nav-item ">
		              		<a class="nav-link" href="./laporan-flying-hours.php">
		                		<span class="sidebar-normal"><i class="material-icons">landscape</i> Darat </span>
		              		</a>
		            	</li> --}}
	         		 </ul>
	        	</div>
	      	</li>
{{-- 	      	<li class="nav-item">
	        	<a class="nav-link" href="{{ route('penugasan_pesawat.create')}}">
	          		<i class="material-icons">content_paste</i>
	          		<p>Penugasan Pesawat WIP</p>
	        	</a>
	      	</li>
	 {{--      	<li class="nav-item">
	        	<a class="nav-link" href="./senarai-mission-brief.php">
	          		<i class="material-icons">assignment</i>
	          		<p>Mission Brief</p>
	        	</a>
	      	</li>
	     	<li class="nav-item">
	        	<a class="nav-link" href="./senarai-passenger-manifest.php">
	          		<i class="material-icons">accessibility_new</i>
	          		<p>Passenger Manifest</p>
	        	</a>
	      	</li>
	      	<li class="nav-item">
	        	<a class="nav-link" href="./senarai-maklumbalas.php">
	          		<i class="material-icons">question_answer</i>
	          		<p>Maklumbalas</p>
	        	</a>
	      	</li>
	      	<li class="nav-item">
	        	<a class="nav-link collapsed" data-toggle="collapse" href="#laporan-operasi" aria-expanded="false"> href="./senarai-laporan-operasi-udara.php">
	          		<i class="material-icons">assessment</i>
	          		<p>Laporan Operasi <b class="caret"></b></p>
	        	</a>
	        	<div class="collapse ml-4" id="laporan-operasi" style="">
	          		<ul class="nav">
	            		<li class="nav-item">
	              			<a class="nav-link" href="./senarai-laporan-operasi-udara.php">
	                			<span class="sidebar-normal"><i class="material-icons">wb_cloudy</i> Udara </span>
	              			</a>
	            		</li>
		            	<li class="nav-item ">
		              		<a class="nav-link" href="./laporan-flying-hours.php">
		                		<span class="sidebar-normal"><i class="material-icons">landscape</i> Darat </span>
		              		</a>
		            	</li>
	         		 </ul>
	        	</div>
	      	</li> --}}
	    
{{--  			<li class="nav-item">
	        	<a class="nav-link collapsed" data-toggle="collapse" href="#laporan" aria-expanded="false"> <!-- href="./laporan.php" -->
	          		<i class="material-icons">print</i>
	          		<p>Laporan <b class="caret"></b></p>
	       		</a>
	       		<div class="collapse ml-4" id="laporan" style="">
	          		<ul class="nav">
		            	<li class="nav-item">
		              		<a class="nav-link" href="./laporan.php">
		                		<span class="sidebar-normal"><i class="material-icons">work</i> Jana </span>
		              		</a>
		            	</li>
		            	<li class="nav-item ">
		              		<a class="nav-link" href="./laporan-flying-hours.php">
		                		<span class="sidebar-normal"><i class="material-icons">alarm</i> Flying hours </span>
		              		</a>
		            	</li>
	          		</ul>
	        	</div>
	      	</li> --}}
			@permission('tetapan')
	      	<li class="nav-item">
	        	<a class="nav-link collapsed" data-toggle="collapse" href="#laporan" aria-expanded="false"> <!-- href="./laporan.php" -->
	          		<i class="material-icons">print</i>
	          		<p>Tetapan <b class="caret"></b></p>
	       		</a>
	       		<div class="collapse ml-4" id="laporan" style="">
	          		<ul class="nav">
		            	<li class="nav-item">
		              		<a class="nav-link" href="{{ route('jawatan.index') }}">
		                		<span class="sidebar-normal"><i class="material-icons">work</i> Jawatan </span>
		              		</a>
		            	</li>
{{-- 		            	<li class="nav-item">
		              		<a class="nav-link" href="{{ route('kategori_pengguna.index') }}">
		                		<span class="sidebar-normal"><i class="material-icons">work</i> Kategori Pengguna </span>
		              		</a>
		            	</li> --}}
		            	<li class="nav-item">
		              		<a class="nav-link" href="{{ route('gred.index') }}">
		                		<span class="sidebar-normal"><i class="material-icons">work</i> Gred </span>
		              		</a>
		            	</li>
		            	<li class="nav-item">
		              		<a class="nav-link" href="{{ route('pengkalan.index') }}">
		                		<span class="sidebar-normal"><i class="material-icons">work</i> Pengkalan </span>
		              		</a>
		            	</li>
		            	<li class="nav-item">
		              		<a class="nav-link" href="{{ route('negeri.index') }}">
		                		<span class="sidebar-normal"><i class="material-icons">work</i> Negeri </span>
		              		</a>
		            	</li>
	          		</ul>
	        	</div>
	      	</li>
	      	@endpermission
			@permission('roles')
	      	<li class="nav-item">
	        	<a class="nav-link" href="{{ route('roles.index') }}">
	          		<i class="material-icons">supervised_user_circle</i>
	         		<p>Peranan & Akses</p>
	        	</a>
	      	</li>
	      	@endpermission
			@permission('user')
	      	<li class="nav-item">
	        	<a class="nav-link" href="{{ route('users.index') }}">
	          		<i class="material-icons">supervised_user_circle</i>
	         		<p>Pengguna</p>
	        	</a>
	      	</li>
	      	@endpermission
	      	<li class="nav-item">
	        	<a class="nav-link btn-logout" href="./index.php">
	          		<i class="material-icons">exit_to_app</i>
	          		<p>Log Keluar</p>
	        	</a>
	     	</li>
	    </ul>
	 </div>
</div>
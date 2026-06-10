<div class="pbmit-title-bar-wrapper">
	<div class="container">
		<div class="pbmit-title-bar-content">
			<div class="pbmit-title-bar-content-inner">
				<div class="pbmit-tbar">
					<div class="pbmit-tbar-inner container">
						<h1 class="pbmit-tbar-title text-white">
							{{ $title }}
						</h1>
					</div>
				</div>
				@if($page)
				<div class="pbmit-breadcrumb">
					<div class="pbmit-breadcrumb-inner">
						{{-- <span>
							<a title="" href="#" class="home">
								<span>{{ $title }}</span>
							</a>
						</span>
						<span class="sep">
							<i class="pbmit-base-icon-angle-right"></i>
						</span> --}}
						<span>
							<span class="post-root post post-post current-item">{{ $page }}</span>
						</span>
					</div>
				</div>
				@endif
			</div>
		</div> 
	</div> 
</div>
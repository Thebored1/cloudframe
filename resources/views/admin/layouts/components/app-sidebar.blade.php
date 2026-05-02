	<div class="sticky">
		<div class="app-sidebar__overlay" data-bs-toggle="sidebar"></div>
			<div class="app-sidebar">
				<div class="side-header">
					<a class="header-brand1" href="{{route('home')}}">
						<img src="{{asset('admin_build/build/logo/cf-logo-bb.png')}}" class="header-brand-img desktop-logo" alt="logo">
						<img src="{{asset('admin_build/build/logo/cf-logo-bb.png')}}" class="header-brand-img toggle-logo"
							alt="logo">
						<img src="{{asset('admin_build/build/logo/cf-logo-crop.png')}}" class="header-brand-img light-logo" alt="logo">
						<img src="{{asset('admin_build/build/logo/cf-logo-bb.png')}}" class="header-brand-img light-logo1"
							alt="logo">
					</a>
					<!-- LOGO -->
				</div>
				<div class="main-sidemenu">
					<div class="slide-left disabled" id="slide-left"><svg xmlns="http://www.w3.org/2000/svg"
							fill="#7b8191" width="24" height="24" viewBox="0 0 24 24">
							<path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z" />
						</svg></div>
					<ul class="side-menu">
						<li class="sub-category">
							<h3>Main</h3>
						</li>
						{{-- <!-- Multilevel For Future use-->
						<li class="slide">
							<a class="side-menu__item" data-bs-toggle="slide" href="javascript:void(0);"><i class="side-menu__icon fe fe-user"></i><span
								class="side-menu__label">Users</span><i
								class="angle fe fe-chevron-right"></i>
							</a>
							<ul class="slide-menu">
								<li class="panel sidetab-menu">
									
									<div class="panel-body tabs-menu-body p-0 border-0">
										<div class="tab-content">
											<div class="tab-pane active" id="side5">
												<ul class="sidemenu-list">
													<li class="side-menu-label1"><a href="javascript:void(0);">Maps</a></li>
													<li><a href="{{url('maps')}}" class="slide-item">Leaflet Maps</a></li>
													<li><a href="{{url('maps1')}}" class="slide-item">Mapel Maps</a></li>
													<li><a href="{{url('maps2')}}" class="slide-item">Vector Maps</a></li>
												</ul>
											</div>
											
										</div>
									</div>
								</li>
							</ul>
						</li> --}}
						<li>
							<a class="side-menu__item has-link" href="{{route('admin.dashboard')}}">
								<i class="side-menu__icon fe fe-airplay"></i>
								<span class="side-menu__label">Dashboards</span></a>
						</li>

					    @if(auth()->user()->isAuthorized(['create-post', 'update-post', 'delete-post', 'create-category', 'update-category', 'delete-category', 'create-tag', 'update-tag', 'delete-tag']))
						
							<li class="sub-category">
								<h3>Blog Post</h3>
							</li>

							@if(auth()->user()->isAuthorized(['create-post']))
							<li>
								<a class="side-menu__item has-link" href="{{route('admin.post.create')}}">
									<i class="side-menu__icon fe fe-plus"></i>
									<span class="side-menu__label">New Post</span></a>
							</li>
							@endif

							@if(auth()->user()->isAuthorized(['create-post', 'update-post', 'delete-post']))
							<li>
								<a class="side-menu__item has-link" href="{{route('admin.post.list')}}">
									<i class="side-menu__icon fe fe-grid"></i>
									<span class="side-menu__label">All Posts</span></a>
							</li>
							@endif
							
							@if(auth()->user()->isAuthorized(['create-category', 'update-category', 'delete-category']))
							<li>
								<a class="side-menu__item has-link" href="{{route('admin.category.list')}}">
									<i class="side-menu__icon fe fe-layers"></i>
									<span class="side-menu__label">Categories</span></a>
							</li>
							@endif
							
							@if(auth()->user()->isAuthorized(['create-tag', 'update-tag', 'delete-tag']))
							<li>
								<a class="side-menu__item has-link" href="{{route('admin.tag.list')}}">
									<i class="side-menu__icon fe fe-tag"></i>
									<span class="side-menu__label">Tags</span></a>
							</li>
							@endif
						@endif
						
						@if(auth()->user()->isAuthorized(['create-user', 'update-user', 'delete-user']))
							<li class="sub-category">
								<h3>Users</h3>
							</li>

							@if(auth()->user()->isAuthorized(['create-user']))
							<li>
								<a class="side-menu__item has-link" href="{{route('admin.user.create')}}">
									<i class="side-menu__icon fe fe-user-plus"></i>
									<span class="side-menu__label">New User</span></a>
							</li>
							@endif

							@if(auth()->user()->isAuthorized(['create-user', 'update-user', 'delete-user']))
							<li>
								<a class="side-menu__item has-link" href="{{route('admin.user.list')}}">
									<i class="side-menu__icon fe fe-users"></i>
									<span class="side-menu__label">All Users</span></a>
							</li>
							@endif
						@endif

						@if(auth()->user()->isAuthorized(['create-role', 'update-role', 'delete-role']))
							<li class="sub-category">
								<h3>Roles</h3>
							</li>
                            
							@if(auth()->user()->isAuthorized(['create-role']))
								<li>
									<a class="side-menu__item has-link" href="{{route('admin.role.create')}}">
										<i class="side-menu__icon fe fe-plus-square"></i>
										<span class="side-menu__label">New Role</span></a>
								</li>
							@endif

							@if(auth()->user()->isAuthorized(['create-role', 'update-role', 'delete-role']))
								<li>
									<a class="side-menu__item has-link" href="{{route('admin.role.list')}}">
										<i class="side-menu__icon fe fe-grid"></i>
										<span class="side-menu__label">All Roles</span></a>
								</li>
							@endif
						@endif

						<li class="sub-category">
							<h3>Setting</h3>
						</li>
						<li>
							<a class="side-menu__item has-link" href="{{route('admin.pagesetting.create')}}">
								<i class="side-menu__icon fe fe-file"></i>
								<span class="side-menu__label">Page</span></a>
						</li>

						{{-- <li class="slide">
							<a class="side-menu__item" data-bs-toggle="slide" href="javascript:void(0);"><i class="side-menu__icon fe fe-box"></i><span
								class="side-menu__label">Components</span><i
								class="angle fe fe-chevron-right"></i>
							</a>
							<ul class="slide-menu">
								<li class="panel sidetab-menu">
									<div class="tab-menu-heading p-0 pb-2 border-0">
										<div class="tabs-menu ">
											<!-- Tabs -->
											<ul class="nav panel-tabs">
												<li><a href="#side13" class="d-flex active" data-bs-toggle="tab"><i class="fe fe-monitor me-2"></i><p>Home</p></a></li>
												<li><a href="#side14" data-bs-toggle="tab" class="d-flex"><i class="fe fe-message-square me-2"></i><p>Chat</p></a></li>
											</ul>
										</div>
									</div>
									<div class="panel-body tabs-menu-body p-0 border-0">
										<div class="tab-content">
											<div class="tab-pane active" id="side13">
												<ul class="sidemenu-list">
													<li class="side-menu-label1"><a href="javascript:void(0);">Components</a></li>
													<li><a href="{{url('cards')}}" class="slide-item"> Cards design</a></li>
													<li><a href="{{url('calendar')}}" class="slide-item"> Default calendar</a></li>
													<li><a href="{{url('calendar2')}}" class="slide-item"> Full calendar</a></li>
													<li><a href="{{url('chat')}}" class="slide-item"> Default Chat</a></li>
													<li><a href="{{url('notify')}}" class="slide-item"> Notifications</a></li>
													<li><a href="{{url('sweetalert')}}" class="slide-item"> Sweet alerts</a></li>
													<li><a href="{{url('rangeslider')}}" class="slide-item"> Range slider</a></li>
													<li><a href="{{url('scroll')}}" class="slide-item"> Content Scroll bar</a></li>
													<li><a href="{{url('loaders')}}" class="slide-item"> Loaders</a></li>
													<li><a href="{{url('counters')}}" class="slide-item"> Counters</a></li>
													<li><a href="{{url('rating')}}" class="slide-item"> Rating</a></li>
													<li><a href="{{url('timeline')}}" class="slide-item"> Timeline</a></li>
													<li><a href="{{url('treeview')}}" class="slide-item"> Treeview</a></li>
												</ul>
												<div class="menutabs-content mt-5 p-0">
													<div class="Annoucement_card">
														<div class="text-center">
															<div>
																<h5 class="title mt-0 mb-1 ms-2 font-weight-bold fs-12"> Go for Premium Account </h5>
																<div class="bg-layer">
																	<img src="{{asset('build/assets/images/pngs/24.png')}}" alt="img" class="text-center mx-auto">
																</div>
																<p class="subtext mt-0 mb-0 ms-2 fs-13 text-center my-2"> $399.9 /Monthly</p>
															</div>
														</div>
														<button class="btn btn-block btn-primary mt-4 fs-14"> Upgrade</button>
													</div>
												</div>
											</div>
											<div class="tab-pane" id="side14">
												<h5 class="mt-3 fw-bold mb-4 text-dark">Recent Chats</h5>
												<div class="main-chat-list tab-pane">
													<div class="media border-0 px-1 new border-top-0">
														<div class="main-img-user online">
															<img alt="" src="{{asset('build/assets/images/users/5.jpg')}}">
														</div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Raymart Santiago</span> <span>10 min</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user">
															<img alt="" src="{{asset('build/assets/images/users/6.jpg')}}"> <span>3</span>
														</div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Ariana Monino</span> <span>30 min</span>
															</div>
															<p>Good Morning</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user online"><img alt="" src="{{asset('build/assets/images/users/9.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Reynante Labares</span> <span>9.40 am</span>
															</div>
															<p> Nice to meet you </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<span class="avatar avatar-md brround bg-danger-transparent text-danger">J</span>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Joyce Chua</span> <span>11.20 am</span>
															</div>
															<p> Hi, How are you? </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/4.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Rolando Paloso</span> <span>1.38 pm</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user">
															<div class="avatar avatar-md brround bg-primary-transparent text-primary">D</div><span>1</span>
														</div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Dexter dela Cruz</span> <span>4.08 pm</span>
															</div>
															<p>Typing...</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/20.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Maricel Villalon</span> <span>8.09 pm</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<span class="avatar avatar-md brround bg-success-transparent text-success">M</span>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Maryjane Pechon</span> <span>1 day ago</span>
															</div>
															<p>I have some work</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/5.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Lovely Dela Cruz</span> <span>3 days ago</span>
															</div>
															<p>I have some work</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="avatar avatar-md brround bg-secondary-transparent"><i class="fe fe-user text-secondary"></i></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Daniel Padilla</span> <span>5 days ago</span>
															</div>
															<p>I have some work</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/3.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>John Pratts</span> <span>20/06/2021</span>
															</div>
															<p>I have some work</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/7.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Socrates Itumay</span> <span>18/07/2021</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
													<div class="media border-0 px-1 new border-bottom-0">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/6.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Samuel Lerin</span> <span>29/07/2021</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</li>
							</ul>
						</li>
						<li class="slide">
							<a class="side-menu__item" data-bs-toggle="slide" href="javascript:void(0);"><i class="side-menu__icon fe fe-cast"></i><span
								class="side-menu__label">Elements</span><i
								class="angle fe fe-chevron-right"></i>
							</a>
							<ul class="slide-menu">
								<li class="panel sidetab-menu">
									<div class="tab-menu-heading p-0 pb-2 border-0">
										<div class="tabs-menu ">
											<!-- Tabs -->
											<ul class="nav panel-tabs">
												<li><a href="#side17" class="d-flex active" data-bs-toggle="tab"><i class="fe fe-monitor me-2"></i><p>Home</p></a></li>
												<li><a href="#side18" data-bs-toggle="tab" class="d-flex"><i class="fe fe-message-square me-2"></i><p>Chat</p></a></li>
											</ul>
										</div>
									</div>
									<div class="panel-body tabs-menu-body p-0 border-0">
										<div class="tab-content">
											<div class="tab-pane active" id="side17">
												<ul class="sidemenu-list">
													<li class="side-menu-label1"><a href="javascript:void(0);">Elements</a></li>
													<li><a href="{{url('alerts')}}" class="slide-item"> Alerts</a></li>
													<li><a href="{{url('buttons')}}" class="slide-item"> Buttons</a></li>
													<li><a href="{{url('colors')}}" class="slide-item"> Colors</a></li>
													<li><a href="{{url('avatarsquare')}}" class="slide-item"> Avatar-Square</a></li>
													<li><a href="{{url('avatar-round')}}" class="slide-item"> Avatar-Rounded</a></li>
													<li><a href="{{url('avatar-radius')}}" class="slide-item"> Avatar-Radius</a></li>
													<li><a href="{{url('dropdown')}}" class="slide-item"> Drop downs</a></li>
													<li><a href="{{url('list')}}" class="slide-item"> List</a></li>
													<li><a href="{{url('tags')}}" class="slide-item"> Tags</a></li>
													<li><a href="{{url('toast')}}" class="slide-item"> Toast</a></li>
													<li><a href="{{url('pagination')}}" class="slide-item"> Pagination</a></li>
													<li><a href="{{url('navigation')}}" class="slide-item"> Navigation</a></li>
													<li><a href="{{url('typography')}}" class="slide-item"> Typography</a></li>
													<li><a href="{{url('breadcrumbs')}}" class="slide-item"> Breadcrumbs</a></li>
													<li><a href="{{url('badge')}}" class="slide-item"> Badges</a></li>
													<li><a href="{{url('panels')}}" class="slide-item"> Panels</a></li>
													<li><a href="{{url('thumbnails')}}" class="slide-item"> Thumbnails</a></li>
												</ul>
												<div class="menutabs-content mt-5 p-0">
													<div class="Annoucement_card">
														<div class="text-center">
															<div>
																<h5 class="title mt-0 mb-1 ms-2 font-weight-bold fs-12"> Go for Premium Account </h5>
																<div class="bg-layer">
																	<img src="{{asset('build/assets/images/pngs/24.png')}}" alt="img" class="text-center mx-auto">
																</div>
																<p class="subtext mt-0 mb-0 ms-2 fs-13 text-center my-2"> $399.9 /Monthly</p>
															</div>
														</div>
														<button class="btn btn-block btn-primary mt-4 fs-14"> Upgrade</button>
													</div>
												</div>
											</div>
											<div class="tab-pane" id="side18">
												<h5 class="mt-3 fw-bold mb-4 text-dark">Recent Chats</h5>
												<div class="main-chat-list tab-pane">
													<div class="media border-0 px-1 new border-top-0">
														<div class="main-img-user online">
															<img alt="" src="{{asset('build/assets/images/users/5.jpg')}}">
														</div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Raymart Santiago</span> <span>10 min</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user">
															<img alt="" src="{{asset('build/assets/images/users/6.jpg')}}"> <span>3</span>
														</div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Ariana Monino</span> <span>30 min</span>
															</div>
															<p>Good Morning</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user online"><img alt="" src="{{asset('build/assets/images/users/9.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Reynante Labares</span> <span>9.40 am</span>
															</div>
															<p> Nice to meet you </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<span class="avatar avatar-md brround bg-danger-transparent text-danger">J</span>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Joyce Chua</span> <span>11.20 am</span>
															</div>
															<p> Hi, How are you? </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/4.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Rolando Paloso</span> <span>1.38 pm</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user">
															<div class="avatar avatar-md brround bg-primary-transparent text-primary">D</div><span>1</span>
														</div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Dexter dela Cruz</span> <span>4.08 pm</span>
															</div>
															<p>Typing...</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/20.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Maricel Villalon</span> <span>8.09 pm</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<span class="avatar avatar-md brround bg-success-transparent text-success">M</span>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Maryjane Pechon</span> <span>1 day ago</span>
															</div>
															<p>I have some work</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/5.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Lovely Dela Cruz</span> <span>3 days ago</span>
															</div>
															<p>I have some work</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="avatar avatar-md brround bg-secondary-transparent"><i class="fe fe-user text-secondary"></i></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Daniel Padilla</span> <span>5 days ago</span>
															</div>
															<p>I have some work</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/3.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>John Pratts</span> <span>20/06/2021</span>
															</div>
															<p>I have some work</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/7.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Socrates Itumay</span> <span>18/07/2021</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
													<div class="media border-0 px-1 new border-bottom-0">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/6.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Samuel Lerin</span> <span>29/07/2021</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</li>
							</ul>
						</li>
						<li class="slide">
							<a class="side-menu__item" data-bs-toggle="slide" href="javascript:void(0);"><i class="side-menu__icon fe fe-database"></i><span
								class="side-menu__label">Advanced Ui</span><i
								class="angle fe fe-chevron-right"></i>
							</a>
							<ul class="slide-menu">
								<li class="panel sidetab-menu">
									<div class="tab-menu-heading p-0 pb-2 border-0">
										<div class="tabs-menu ">
											<!-- Tabs -->
											<ul class="nav panel-tabs">
												<li><a href="#side21" class="d-flex active" data-bs-toggle="tab"><i class="fe fe-monitor me-2"></i><p>Home</p></a></li>
												<li><a href="#side22" data-bs-toggle="tab" class="d-flex"><i class="fe fe-message-square me-2"></i><p>Chat</p></a></li>
											</ul>
										</div>
									</div>
									<div class="panel-body tabs-menu-body p-0 border-0">
										<div class="tab-content">
											<div class="tab-pane active" id="side21">
												<ul class="sidemenu-list">
													<li class="side-menu-label1"><a href="javascript:void(0);">Advanced Ui</a></li>
													<li><a href="{{url('mediaobject')}}" class="slide-item"> Media Object</a></li>
													<li><a href="{{url('accordion')}}" class="slide-item"> Accordions</a></li>
													<li><a href="{{url('tabs')}}" class="slide-item"> Tabs</a></li>
													<li><a href="{{url('chart')}}" class="slide-item"> Charts</a></li>
													<li><a href="{{url('modal')}}" class="slide-item"> Modal</a></li>
													<li><a href="{{url('tooltipandpopover')}}" class="slide-item"> Tooltip and popover</a></li>
													<li><a href="{{url('progress')}}" class="slide-item"> Progress</a></li>
													<li><a href="{{url('carousel')}}" class="slide-item"> Carousels</a></li>
													<li><a href="{{url('footers')}}" class="slide-item"> Footers</a></li>
													<li><a href="{{url('users-list')}}" class="slide-item"> User List</a></li>
													<li><a href="{{url('search')}}" class="slide-item">Search</a></li>
													<li><a href="{{url('crypto-currencies')}}" class="slide-item"> Crypto-currencies</a></li>
												</ul>
												<div class="menutabs-content mt-5 p-0">
													<div class="Annoucement_card">
														<div class="text-center">
															<div>
																<h5 class="title mt-0 mb-1 ms-2 font-weight-bold fs-12"> Go for Premium Account </h5>
																<div class="bg-layer">
																	<img src="{{asset('build/assets/images/pngs/24.png')}}" alt="img" class="text-center mx-auto">
																</div>
																<p class="subtext mt-0 mb-0 ms-2 fs-13 text-center my-2"> $399.9 /Monthly</p>
															</div>
														</div>
														<button class="btn btn-block btn-primary mt-4 fs-14"> Upgrade</button>
													</div>
												</div>
											</div>
											<div class="tab-pane" id="side22">
												<h5 class="mt-3 fw-bold mb-4 text-dark">Recent Chats</h5>
												<div class="main-chat-list tab-pane">
													<div class="media border-0 px-1 new border-top-0">
														<div class="main-img-user online">
															<img alt="" src="{{asset('build/assets/images/users/5.jpg')}}">
														</div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Raymart Santiago</span> <span>10 min</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user">
															<img alt="" src="{{asset('build/assets/images/users/6.jpg')}}"> <span>3</span>
														</div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Ariana Monino</span> <span>30 min</span>
															</div>
															<p>Good Morning</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user online"><img alt="" src="{{asset('build/assets/images/users/9.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Reynante Labares</span> <span>9.40 am</span>
															</div>
															<p> Nice to meet you </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<span class="avatar avatar-md brround bg-danger-transparent text-danger">J</span>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Joyce Chua</span> <span>11.20 am</span>
															</div>
															<p> Hi, How are you? </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/4.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Rolando Paloso</span> <span>1.38 pm</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user">
															<div class="avatar avatar-md brround bg-primary-transparent text-primary">D</div><span>1</span>
														</div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Dexter dela Cruz</span> <span>4.08 pm</span>
															</div>
															<p>Typing...</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/20.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Maricel Villalon</span> <span>8.09 pm</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<span class="avatar avatar-md brround bg-success-transparent text-success">M</span>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Maryjane Pechon</span> <span>1 day ago</span>
															</div>
															<p>I have some work</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/5.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Lovely Dela Cruz</span> <span>3 days ago</span>
															</div>
															<p>I have some work</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="avatar avatar-md brround bg-secondary-transparent"><i class="fe fe-user text-secondary"></i></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Daniel Padilla</span> <span>5 days ago</span>
															</div>
															<p>I have some work</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/3.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>John Pratts</span> <span>20/06/2021</span>
															</div>
															<p>I have some work</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/7.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Socrates Itumay</span> <span>18/07/2021</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
													<div class="media border-0 px-1 new border-bottom-0">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/6.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Samuel Lerin</span> <span>29/07/2021</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</li>
							</ul>
						</li>
						<li class="sub-category">
							<h3>Pages</h3>
						</li>
						<li class="slide">
							<a class="side-menu__item" data-bs-toggle="slide" href="javascript:void(0);"><i class="side-menu__icon fe fe-layers"></i><span
								class="side-menu__label">Pages</span><i
								class="angle fe fe-chevron-right"></i>
							</a>
							<ul class="slide-menu">
								<li class="panel sidetab-menu">
									<div class="tab-menu-heading p-0 pb-2 border-0">
										<div class="tabs-menu ">
											<!-- Tabs -->
											<ul class="nav panel-tabs">
												<li><a href="#side25" class="d-flex active" data-bs-toggle="tab"><i class="fe fe-monitor me-2"></i><p>Home</p></a></li>
												<li><a href="#side26" data-bs-toggle="tab" class="d-flex"><i class="fe fe-message-square me-2"></i><p>Chat</p></a></li>
											</ul>
										</div>
									</div>
									<div class="panel-body tabs-menu-body p-0 border-0">
										<div class="tab-content">
											<div class="tab-pane active" id="side25">
												<ul class="sidemenu-list">
													<li class="side-menu-label1"><a href="javascript:void(0);">Pages</a></li>
													<li class="sub-slide">
														<a class="sub-side-menu__item" data-bs-toggle="sub-slide" href="javascript:void(0);"><span
																class="sub-side-menu__label">Custom Pages</span><i
																class="sub-angle fe fe-chevron-right"></i></a>
														<ul class="sub-slide-menu">
															<li><a class="sub-slide-item" href="{{url('login')}}">Login</a></li>
															<li><a class="sub-slide-item" href="{{url('register')}}">Register</a></li>
															<li><a class="sub-slide-item" href="{{url('forgot-password')}}">Forgot Password</a></li>
															<li><a class="sub-slide-item" href="{{url('lockscreen')}}">Lock screen</a></li>
														</ul>
													</li>
													<li class="sub-slide">
														<a class="sub-side-menu__item" data-bs-toggle="sub-slide" href="javascript:void(0);"><span
																class="sub-side-menu__label">Error Pages</span><i
																class="sub-angle fe fe-chevron-right"></i></a>
														<ul class="sub-slide-menu">
															<li><a class="sub-slide-item" href="{{url('error400')}}">400</a></li>
															<li><a class="sub-slide-item" href="{{url('error401')}}">401</a></li>
															<li><a class="sub-slide-item" href="{{url('error403')}}">403</a></li>
															<li><a class="sub-slide-item" href="{{url('error404')}}">404</a></li>
															<li><a class="sub-slide-item" href="{{url('error500')}}">500</a></li>
															<li><a class="sub-slide-item" href="{{url('error503')}}">503</a></li>
														</ul>
													</li>
													<li class="sub-slide">
														<a class="sub-side-menu__item" data-bs-toggle="sub-slide" href="javascript:void(0);"><span
																class="sub-side-menu__label">File Manager</span><i
																class="sub-angle fe fe-chevron-right"></i></a>
														<ul class="sub-slide-menu">
															<li><a class="sub-slide-item" href="{{url('file-manager')}}">File Manager</a></li>
															<li><a class="sub-slide-item" href="{{url('filemanager-list')}}">File Manager List</a></li>
															<li><a class="sub-slide-item" href="{{url('filemanager-details')}}">File Details</a></li>
															<li><a class="sub-slide-item" href="{{url('file-attachments')}}">File Attachments</a></li>
														</ul>
													</li>
													<li class="sub-slide">
														<a class="sub-side-menu__item" data-bs-toggle="sub-slide" href="javascript:void(0);"><span
																class="sub-side-menu__label">E-Commerce</span><i
																class="sub-angle fe fe-chevron-right"></i></a>
														<ul class="sub-slide-menu">
															<li><a class="sub-slide-item" href="{{url('shop')}}">Shop</a></li>
															<li><a class="sub-slide-item" href="{{url('shop-description')}}">Product Details</a></li>
															<li><a class="sub-slide-item" href="{{url('cart')}}">Shopping Cart</a></li>
															<li><a class="sub-slide-item" href="{{url('add-product')}}">Add Product</a></li>
															<li><a class="sub-slide-item" href="{{url('wishlist')}}">Wishlist</a></li>
															<li><a class="sub-slide-item" href="{{url('checkout')}}">Checkout</a></li>
														</ul>
													</li>
													<li class="sub-slide">
														<a class="sub-side-menu__item" data-bs-toggle="sub-slide" href="javascript:void(0);"><span
																class="sub-side-menu__label">Blog Pages</span><i
																class="sub-angle fe fe-chevron-right"></i></a>
														<ul class="sub-slide-menu">
															<li><a class="sub-slide-item" href="{{url('blog')}}">Blog</a></li>
															<li><a class="sub-slide-item" href="{{url('blog-details')}}">Blog Details</a></li>
															<li><a class="sub-slide-item" href="{{url('blog-post')}}">Blog Post</a></li>
														</ul>
													</li>
													<li><a href="{{url('profile')}}" class="slide-item"> Profile</a></li>
													<li><a href="{{url('editprofile')}}" class="slide-item"> Edit Profile</a></li>
													<li><a href="{{url('email')}}" class="slide-item"> Mail-Inbox</a></li>
													<li><a href="{{url('emailservices')}}" class="slide-item"> Mail-Compose</a></li>
													<li><a href="{{url('mail-read')}}" class="slide-item"> Mail-Read</a></li>
													<li><a href="{{url('gallery')}}" class="slide-item"> Gallery</a></li>
													<li><a href="{{url('about')}}" class="slide-item"> About Company</a></li>
													<li><a href="{{url('services')}}" class="slide-item"> Services</a></li>
													<li><a href="{{url('faq')}}" class="slide-item"> FAQS</a></li>
													<li><a href="{{url('terms')}}" class="slide-item"> Terms</a></li>
													<li><a href="{{url('invoice')}}" class="slide-item"> Invoice</a></li>
													<li><a href="{{url('notify-list')}}" class="slide-item"> Notification List</a></li>
													<li><a href="{{url('pricing')}}" class="slide-item"> Pricing Tables</a></li>
													<li><a href="{{url('switcher')}}" class="slide-item"> Switcher</a></li>
													<li><a href="{{url('emptypage')}}" class="slide-item"> Empty Page</a></li>
													<li><a href="{{url('construction')}}" class="slide-item"> Under Construction</a></li>
												</ul>
												<div class="menutabs-content mt-5 p-0">
													<div class="Annoucement_card">
														<div class="text-center">
															<div>
																<h5 class="title mt-0 mb-1 ms-2 font-weight-bold fs-12"> Go for Premium Account </h5>
																<div class="bg-layer">
																	<img src="{{asset('build/assets/images/pngs/24.png')}}" alt="img" class="text-center mx-auto">
																</div>
																<p class="subtext mt-0 mb-0 ms-2 fs-13 text-center my-2"> $399.9 /Monthly</p>
															</div>
														</div>
														<button class="btn btn-block btn-primary mt-4 fs-14"> Upgrade</button>
													</div>
												</div>
											</div>
											<div class="tab-pane" id="side26">
												<h5 class="mt-3 fw-bold mb-4 text-dark">Recent Chats</h5>
												<div class="main-chat-list tab-pane">
													<div class="media border-0 px-1 new border-top-0">
														<div class="main-img-user online">
															<img alt="" src="{{asset('build/assets/images/users/5.jpg')}}">
														</div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Raymart Santiago</span> <span>10 min</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user">
															<img alt="" src="{{asset('build/assets/images/users/6.jpg')}}"> <span>3</span>
														</div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Ariana Monino</span> <span>30 min</span>
															</div>
															<p>Good Morning</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user online"><img alt="" src="{{asset('build/assets/images/users/9.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Reynante Labares</span> <span>9.40 am</span>
															</div>
															<p> Nice to meet you </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<span class="avatar avatar-md brround bg-danger-transparent text-danger">J</span>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Joyce Chua</span> <span>11.20 am</span>
															</div>
															<p> Hi, How are you? </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/4.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Rolando Paloso</span> <span>1.38 pm</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user">
															<div class="avatar avatar-md brround bg-primary-transparent text-primary">D</div><span>1</span>
														</div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Dexter dela Cruz</span> <span>4.08 pm</span>
															</div>
															<p>Typing...</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/20.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Maricel Villalon</span> <span>8.09 pm</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<span class="avatar avatar-md brround bg-success-transparent text-success">M</span>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Maryjane Pechon</span> <span>1 day ago</span>
															</div>
															<p>I have some work</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/5.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Lovely Dela Cruz</span> <span>3 days ago</span>
															</div>
															<p>I have some work</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="avatar avatar-md brround bg-secondary-transparent"><i class="fe fe-user text-secondary"></i></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Daniel Padilla</span> <span>5 days ago</span>
															</div>
															<p>I have some work</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/3.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>John Pratts</span> <span>20/06/2021</span>
															</div>
															<p>I have some work</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/7.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Socrates Itumay</span> <span>18/07/2021</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
													<div class="media border-0 px-1 new border-bottom-0">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/6.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Samuel Lerin</span> <span>29/07/2021</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</li>
							</ul>
						</li>
						<li class="sub-category">
							<h3>Forms & Icons</h3>
						</li>
						<li class="slide">
							<a class="side-menu__item" data-bs-toggle="slide" href="javascript:void(0);"><i class="side-menu__icon fe fe-file"></i><span
								class="side-menu__label">Forms</span><i
								class="angle fe fe-chevron-right"></i>
							</a>
							<ul class="slide-menu">
								<li class="panel sidetab-menu">
									<div class="tab-menu-heading p-0 pb-2 border-0">
										<div class="tabs-menu ">
											<!-- Tabs -->
											<ul class="nav panel-tabs">
												<li><a href="#side29" class="d-flex active" data-bs-toggle="tab"><i class="fe fe-monitor me-2"></i><p>Home</p></a></li>
													<li><a href="#side30" data-bs-toggle="tab" class="d-flex"><i class="fe fe-message-square me-2"></i><p>Chat</p></a></li>
											</ul>
										</div>
									</div>
									<div class="panel-body tabs-menu-body p-0 border-0">
										<div class="tab-content">
											<div class="tab-pane active" id="side29">
												<ul class="sidemenu-list">
													<li class="side-menu-label1"><a href="javascript:void(0);">Forms</a></li>
													<li><a href="{{url('form-elements')}}" class="slide-item"> Form Elements</a></li>
													<li><a href="{{url('form-editor')}}" class="slide-item"> Form Editor</a></li>
													<li><a href="{{url('form-wizard')}}" class="slide-item"> Form Wizard</a></li>
													<li><a href="{{url('form-validation')}}" class="slide-item"> Form Validation</a></li>
													<li><a href="{{url('form-layouts')}}" class="slide-item"> Form Layouts</a></li>
												</ul>
												<div class="menutabs-content mt-5 p-0">
													<div class="Annoucement_card">
														<div class="text-center">
															<div>
																<h5 class="title mt-0 mb-1 ms-2 font-weight-bold fs-12"> Go for Premium Account </h5>
																<div class="bg-layer">
																	<img src="{{asset('build/assets/images/pngs/24.png')}}" alt="img" class="text-center mx-auto">
																</div>
																<p class="subtext mt-0 mb-0 ms-2 fs-13 text-center my-2"> $399.9 /Monthly</p>
															</div>
														</div>
														<button class="btn btn-block btn-primary mt-4 fs-14"> Upgrade</button>
													</div>
												</div>
											</div>
											<div class="tab-pane" id="side30">
												<h5 class="mt-3 fw-bold mb-4 text-dark">Recent Chats</h5>
												<div class="main-chat-list tab-pane">
													<div class="media border-0 px-1 new border-top-0">
														<div class="main-img-user online">
															<img alt="" src="{{asset('build/assets/images/users/5.jpg')}}">
														</div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Raymart Santiago</span> <span>10 min</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user">
															<img alt="" src="{{asset('build/assets/images/users/6.jpg')}}"> <span>3</span>
														</div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Ariana Monino</span> <span>30 min</span>
															</div>
															<p>Good Morning</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user online"><img alt="" src="{{asset('build/assets/images/users/9.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Reynante Labares</span> <span>9.40 am</span>
															</div>
															<p> Nice to meet you </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<span class="avatar avatar-md brround bg-danger-transparent text-danger">J</span>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Joyce Chua</span> <span>11.20 am</span>
															</div>
															<p> Hi, How are you? </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/4.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Rolando Paloso</span> <span>1.38 pm</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user">
															<div class="avatar avatar-md brround bg-primary-transparent text-primary">D</div><span>1</span>
														</div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Dexter dela Cruz</span> <span>4.08 pm</span>
															</div>
															<p>Typing...</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/20.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Maricel Villalon</span> <span>8.09 pm</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<span class="avatar avatar-md brround bg-success-transparent text-success">M</span>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Maryjane Pechon</span> <span>1 day ago</span>
															</div>
															<p>I have some work</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/5.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Lovely Dela Cruz</span> <span>3 days ago</span>
															</div>
															<p>I have some work</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="avatar avatar-md brround bg-secondary-transparent"><i class="fe fe-user text-secondary"></i></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Daniel Padilla</span> <span>5 days ago</span>
															</div>
															<p>I have some work</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/3.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>John Pratts</span> <span>20/06/2021</span>
															</div>
															<p>I have some work</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/7.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Socrates Itumay</span> <span>18/07/2021</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
													<div class="media border-0 px-1 new border-bottom-0">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/6.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Samuel Lerin</span> <span>29/07/2021</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</li>
							</ul>
						</li>
						<li class="slide">
							<a class="side-menu__item" data-bs-toggle="slide" href="javascript:void(0);"><i class="side-menu__icon fe fe-disc"></i><span
								class="side-menu__label">Icons</span><i
								class="angle fe fe-chevron-right"></i>
							</a>
							<ul class="slide-menu">
								<li class="panel sidetab-menu">
									<div class="tab-menu-heading p-0 pb-2 border-0">
										<div class="tabs-menu ">
											<!-- Tabs -->
											<ul class="nav panel-tabs">
												<li><a href="#side33" class="d-flex active" data-bs-toggle="tab"><i class="fe fe-monitor me-2"></i><p>Home</p></a></li>
												<li><a href="#side34" data-bs-toggle="tab" class="d-flex"><i class="fe fe-message-square me-2"></i><p>Chat</p></a></li>
											</ul>
										</div>
									</div>
									<div class="panel-body tabs-menu-body p-0 border-0">
										<div class="tab-content">
											<div class="tab-pane active" id="side33">
												<ul class="sidemenu-list">
													<li class="side-menu-label1"><a href="javascript:void(0);">Icons</a></li>
													<li><a href="{{url('icons')}}" class="slide-item"> Font Awesome</a></li>
													<li><a href="{{url('icons2')}}" class="slide-item"> Material Design Icons</a></li>
													<li><a href="{{url('icons3')}}" class="slide-item"> Simple Line Icons</a></li>
													<li><a href="{{url('icons4')}}" class="slide-item"> Feather Icons</a></li>
													<li><a href="{{url('icons5')}}" class="slide-item"> Ionic Icons</a></li>
													<li><a href="{{url('icons6')}}" class="slide-item"> Flag Icons</a></li>
													<li><a href="{{url('icons7')}}" class="slide-item"> pe7 Icons</a></li>
													<li><a href="{{url('icons8')}}" class="slide-item"> Themify Icons</a></li>
													<li><a href="{{url('icons9')}}" class="slide-item">Typicons Icons</a></li>
													<li><a href="{{url('icons10')}}" class="slide-item">Weather Icons</a></li>
													<li><a href="{{url('icons11')}}" class="slide-item">Bootstrap5 SVG Icons</a></li>
												</ul>
												<div class="menutabs-content mt-5 p-0">
													<div class="Annoucement_card">
														<div class="text-center">
															<div>
																<h5 class="title mt-0 mb-1 ms-2 font-weight-bold fs-12"> Go for Premium Account </h5>
																<div class="bg-layer">
																	<img src="{{asset('build/assets/images/pngs/24.png')}}" alt="img" class="text-center mx-auto">
																</div>
																<p class="subtext mt-0 mb-0 ms-2 fs-13 text-center my-2"> $399.9 /Monthly</p>
															</div>
														</div>
														<button class="btn btn-block btn-primary mt-4 fs-14"> Upgrade</button>
													</div>
												</div>
											</div>
											<div class="tab-pane" id="side34">
												<h5 class="mt-3 fw-bold mb-4 text-dark">Recent Chats</h5>
												<div class="main-chat-list tab-pane">
													<div class="media border-0 px-1 new border-top-0">
														<div class="main-img-user online">
															<img alt="" src="{{asset('build/assets/images/users/5.jpg')}}">
														</div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Raymart Santiago</span> <span>10 min</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user">
															<img alt="" src="{{asset('build/assets/images/users/6.jpg')}}"> <span>3</span>
														</div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Ariana Monino</span> <span>30 min</span>
															</div>
															<p>Good Morning</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user online"><img alt="" src="{{asset('build/assets/images/users/9.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Reynante Labares</span> <span>9.40 am</span>
															</div>
															<p> Nice to meet you </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<span class="avatar avatar-md brround bg-danger-transparent text-danger">J</span>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Joyce Chua</span> <span>11.20 am</span>
															</div>
															<p> Hi, How are you? </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/4.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Rolando Paloso</span> <span>1.38 pm</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user">
															<div class="avatar avatar-md brround bg-primary-transparent text-primary">D</div><span>1</span>
														</div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Dexter dela Cruz</span> <span>4.08 pm</span>
															</div>
															<p>Typing...</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/20.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Maricel Villalon</span> <span>8.09 pm</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<span class="avatar avatar-md brround bg-success-transparent text-success">M</span>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Maryjane Pechon</span> <span>1 day ago</span>
															</div>
															<p>I have some work</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/5.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Lovely Dela Cruz</span> <span>3 days ago</span>
															</div>
															<p>I have some work</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="avatar avatar-md brround bg-secondary-transparent"><i class="fe fe-user text-secondary"></i></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Daniel Padilla</span> <span>5 days ago</span>
															</div>
															<p>I have some work</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/3.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>John Pratts</span> <span>20/06/2021</span>
															</div>
															<p>I have some work</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/7.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Socrates Itumay</span> <span>18/07/2021</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
													<div class="media border-0 px-1 new border-bottom-0">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/6.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Samuel Lerin</span> <span>29/07/2021</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</li>
							</ul>
						</li>
						<li class="sub-category">
							<h3>Charts & Tables</h3>
						</li>
						<li class="slide">
							<a class="side-menu__item" data-bs-toggle="slide" href="javascript:void(0);"><i class="side-menu__icon fe fe-bar-chart"></i><span
								class="side-menu__label">Charts</span><i
								class="angle fe fe-chevron-right"></i></a>
							<ul class="slide-menu">
								<li class="panel sidetab-menu">
									<div class="tab-menu-heading p-0 pb-2 border-0">
										<div class="tabs-menu ">
											<!-- Tabs -->
											<ul class="nav panel-tabs">
												<li><a href="#side37" class="d-flex active" data-bs-toggle="tab"><i class="fe fe-monitor me-2"></i><p>Home</p></a></li>
												<li><a href="#side38" data-bs-toggle="tab" class="d-flex"><i class="fe fe-message-square me-2"></i><p>Chat</p></a></li>
											</ul>
										</div>
									</div>
									<div class="panel-body tabs-menu-body p-0 border-0">
										<div class="tab-content">
											<div class="tab-pane active" id="side37">
												<ul class="sidemenu-list">
													<li class="side-menu-label1"><a href="javascript:void(0);">Charts</a></li>
													<li><a href="{{url('chart-chartist')}}" class="slide-item">Chart Js</a></li>
													<li><a href="{{url('chart-flot')}}" class="slide-item"> Flot Charts</a></li>
													<li><a href="{{url('chart-echart')}}" class="slide-item"> ECharts</a></li>
													<li><a href="{{url('chart-morris')}}" class="slide-item"> Morris Charts</a></li>
													<li><a href="{{url('charts')}}" class="slide-item"> C3 Bar Charts</a></li>
													<li><a href="{{url('chart-line')}}" class="slide-item"> C3 Line Charts</a></li>
													<li><a href="{{url('chart-donut')}}" class="slide-item"> C3 Donut Charts</a></li>
													<li><a href="{{url('chart-pie')}}" class="slide-item"> C3 Pie charts</a></li>
												</ul>
												<div class="menutabs-content mt-5 p-0">
													<div class="Annoucement_card">
														<div class="text-center">
															<div>
																<h5 class="title mt-0 mb-1 ms-2 font-weight-bold fs-12"> Go for Premium Account </h5>
																<div class="bg-layer">
																	<img src="{{asset('build/assets/images/pngs/24.png')}}" alt="img" class="text-center mx-auto">
																</div>
																<p class="subtext mt-0 mb-0 ms-2 fs-13 text-center my-2"> $399.9 /Monthly</p>
															</div>
														</div>
														<button class="btn btn-block btn-primary mt-4 fs-14"> Upgrade</button>
													</div>
												</div>
											</div>
											<div class="tab-pane" id="side38">
												<h5 class="mt-3 fw-bold mb-4 text-dark">Recent Chats</h5>
												<div class="main-chat-list tab-pane">
													<div class="media border-0 px-1 new border-top-0">
														<div class="main-img-user online">
															<img alt="" src="{{asset('build/assets/images/users/5.jpg')}}">
														</div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Raymart Santiago</span> <span>10 min</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user">
															<img alt="" src="{{asset('build/assets/images/users/6.jpg')}}"> <span>3</span>
														</div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Ariana Monino</span> <span>30 min</span>
															</div>
															<p>Good Morning</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user online"><img alt="" src="{{asset('build/assets/images/users/9.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Reynante Labares</span> <span>9.40 am</span>
															</div>
															<p> Nice to meet you </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<span class="avatar avatar-md brround bg-danger-transparent text-danger">J</span>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Joyce Chua</span> <span>11.20 am</span>
															</div>
															<p> Hi, How are you? </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/4.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Rolando Paloso</span> <span>1.38 pm</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user">
															<div class="avatar avatar-md brround bg-primary-transparent text-primary">D</div><span>1</span>
														</div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Dexter dela Cruz</span> <span>4.08 pm</span>
															</div>
															<p>Typing...</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/20.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Maricel Villalon</span> <span>8.09 pm</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<span class="avatar avatar-md brround bg-success-transparent text-success">M</span>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Maryjane Pechon</span> <span>1 day ago</span>
															</div>
															<p>I have some work</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/5.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Lovely Dela Cruz</span> <span>3 days ago</span>
															</div>
															<p>I have some work</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="avatar avatar-md brround bg-secondary-transparent"><i class="fe fe-user text-secondary"></i></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Daniel Padilla</span> <span>5 days ago</span>
															</div>
															<p>I have some work</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/3.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>John Pratts</span> <span>20/06/2021</span>
															</div>
															<p>I have some work</p>
														</div>
													</div>
													<div class="media border-0 px-1 new">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/7.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Socrates Itumay</span> <span>18/07/2021</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
													<div class="media border-0 px-1 new border-bottom-0">
														<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/6.jpg')}}"></div>
														<div class="media-body">
															<div class="media-contact-name">
																<span>Samuel Lerin</span> <span>29/07/2021</span>
															</div>
															<p> Hey! there I'm available </p>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</li>
							</ul>
						</li>
						<li class="slide">
							<a class="side-menu__item" data-bs-toggle="slide" href="javascript:void(0);"><i class="side-menu__icon fe fe-clipboard"></i><span
								class="side-menu__label">Tables</span><i
								class="angle fe fe-chevron-right"></i></a>
								<ul class="slide-menu">
									<li class="panel sidetab-menu">
										<div class="tab-menu-heading p-0 pb-2 border-0">
											<div class="tabs-menu ">
												<ul class="nav panel-tabs">
													<li><a href="#side42" class="d-flex active" data-bs-toggle="tab"><i class="fe fe-monitor me-2"></i><p>Home</p></a></li>
													<li><a href="#side43" data-bs-toggle="tab" class="d-flex"><i class="fe fe-message-square me-2"></i><p>Chat</p></a></li>
												</ul>
											</div>
										</div>
										<div class="panel-body tabs-menu-body p-0 border-0">
											<div class="tab-content">
												<div class="tab-pane active" id="side42">
													<ul class="sidemenu-list">
														<li class="side-menu-label1"><a href="javascript:void(0);">Tables</a></li>
														<li><a href="{{url('tables')}}" class="slide-item">Default table</a></li>
														<li><a href="{{url('datatable')}}" class="slide-item"> Data Tables</a></li>
														<li><a href="{{url('edit-table')}}" class="slide-item"> Edit Tables</a></li>
													</ul>
													<div class="menutabs-content mt-5 p-0">
														<div class="Annoucement_card">
															<div class="text-center">
																<div>
																	<h5 class="title mt-0 mb-1 ms-2 font-weight-bold fs-12"> Go for Premium Account </h5>
																	<div class="bg-layer">
																		<img src="{{asset('build/assets/images/pngs/24.png')}}" alt="img" class="text-center mx-auto">
																	</div>
																	<p class="subtext mt-0 mb-0 ms-2 fs-13 text-center my-2"> $399.9 /Monthly</p>
																</div>
															</div>
															<button class="btn btn-block btn-primary mt-4 fs-14"> Upgrade</button>
														</div>
													</div>
												</div>
												<div class="tab-pane" id="side43">
													<h5 class="mt-3 fw-bold mb-4 text-dark">Recent Chats</h5>
													<div class="main-chat-list tab-pane">
														<div class="media border-0 px-1 new border-top-0">
															<div class="main-img-user online">
																<img alt="" src="{{asset('build/assets/images/users/5.jpg')}}">
															</div>
															<div class="media-body">
																<div class="media-contact-name">
																	<span>Raymart Santiago</span> <span>10 min</span>
																</div>
																<p> Hey! there I'm available </p>
															</div>
														</div>
														<div class="media border-0 px-1 new">
															<div class="main-img-user">
																<img alt="" src="{{asset('build/assets/images/users/6.jpg')}}"> <span>3</span>
															</div>
															<div class="media-body">
																<div class="media-contact-name">
																	<span>Ariana Monino</span> <span>30 min</span>
																</div>
																<p>Good Morning</p>
															</div>
														</div>
														<div class="media border-0 px-1 new">
															<div class="main-img-user online"><img alt="" src="{{asset('build/assets/images/users/9.jpg')}}"></div>
															<div class="media-body">
																<div class="media-contact-name">
																	<span>Reynante Labares</span> <span>9.40 am</span>
																</div>
																<p> Nice to meet you </p>
															</div>
														</div>
														<div class="media border-0 px-1 new">
															<span class="avatar avatar-md brround bg-danger-transparent text-danger">J</span>
															<div class="media-body">
																<div class="media-contact-name">
																	<span>Joyce Chua</span> <span>11.20 am</span>
																</div>
																<p> Hi, How are you? </p>
															</div>
														</div>
														<div class="media border-0 px-1 new">
															<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/4.jpg')}}"></div>
															<div class="media-body">
																<div class="media-contact-name">
																	<span>Rolando Paloso</span> <span>1.38 pm</span>
																</div>
																<p> Hey! there I'm available </p>
															</div>
														</div>
														<div class="media border-0 px-1 new">
															<div class="main-img-user">
																<div class="avatar avatar-md brround bg-primary-transparent text-primary">D</div><span>1</span>
															</div>
															<div class="media-body">
																<div class="media-contact-name">
																	<span>Dexter dela Cruz</span> <span>4.08 pm</span>
																</div>
																<p>Typing...</p>
															</div>
														</div>
														<div class="media border-0 px-1 new">
															<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/20.jpg')}}"></div>
															<div class="media-body">
																<div class="media-contact-name">
																	<span>Maricel Villalon</span> <span>8.09 pm</span>
																</div>
																<p> Hey! there I'm available </p>
															</div>
														</div>
														<div class="media border-0 px-1 new">
															<span class="avatar avatar-md brround bg-success-transparent text-success">M</span>
															<div class="media-body">
																<div class="media-contact-name">
																	<span>Maryjane Pechon</span> <span>1 day ago</span>
																</div>
																<p>I have some work</p>
															</div>
														</div>
														<div class="media border-0 px-1 new">
															<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/5.jpg')}}"></div>
															<div class="media-body">
																<div class="media-contact-name">
																	<span>Lovely Dela Cruz</span> <span>3 days ago</span>
																</div>
																<p>I have some work</p>
															</div>
														</div>
														<div class="media border-0 px-1 new">
															<div class="avatar avatar-md brround bg-secondary-transparent"><i class="fe fe-user text-secondary"></i></div>
															<div class="media-body">
																<div class="media-contact-name">
																	<span>Daniel Padilla</span> <span>5 days ago</span>
																</div>
																<p>I have some work</p>
															</div>
														</div>
														<div class="media border-0 px-1 new">
															<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/3.jpg')}}"></div>
															<div class="media-body">
																<div class="media-contact-name">
																	<span>John Pratts</span> <span>20/06/2021</span>
																</div>
																<p>I have some work</p>
															</div>
														</div>
														<div class="media border-0 px-1 new">
															<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/7.jpg')}}"></div>
															<div class="media-body">
																<div class="media-contact-name">
																	<span>Socrates Itumay</span> <span>18/07/2021</span>
																</div>
																<p> Hey! there I'm available </p>
															</div>
														</div>
														<div class="media border-0 px-1 new border-bottom-0">
															<div class="main-img-user"><img alt="" src="{{asset('build/assets/images/users/6.jpg')}}"></div>
															<div class="media-body">
																<div class="media-contact-name">
																	<span>Samuel Lerin</span> <span>29/07/2021</span>
																</div>
																<p> Hey! there I'm available </p>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</li>
								</ul>
						</li> --}}
					</ul>
					<div class="slide-right" id="slide-right"><svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191"
							width="24" height="24" viewBox="0 0 24 24">
							<path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z" />
						</svg></div>
				</div>
		</div>
	</div>
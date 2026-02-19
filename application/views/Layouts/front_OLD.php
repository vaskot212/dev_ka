<!DOCTYPE HTML>
<html class="no-js" lang="<?php echo (!empty($tpl['select_language']['short_lang'])) ? $tpl['select_language']['short_lang'] : 'en'; ?>">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <?php require INSTALL_PATH . 'application/views/GzFront/component/meta.php'; ?>
        <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0">
        <meta name="format-detection" content="telephone=no">
        <link rel="icon" sizes="32x32" type="image/x-icon" href="<?php echo INSTALL_URL . UPLOAD_PATH . 'image/'; ?>favicon-32x32.png">
        <link rel="icon" sizes="32x32" type="image/x-icon" href="<?php echo INSTALL_URL . UPLOAD_PATH . 'image/'; ?>favicon-16x16.png">
        <?php require INSTALL_PATH . 'application/views/GzFront/component/head.php'; ?>
        <?php
        foreach ($this->controller->js as $js) {
            echo '<script type="text/javascript" src="' . (isset($js['remote']) && $js['remote'] ? NULL : INSTALL_URL) . $js['path'] . $js['file'] . '"></script>';
        }
        ?>
    </head>
    <body>
        <div id="container-url-id" style="display: none;"><?php echo INSTALL_URL; ?></div>
        <div class="body-wrapper off-canvas-menu-wrap">
            <div class="body-innerwrapper body_innerwrapper_overflow">
                <?php
                require $content_tpl;
                ?>
            </div>
        </div>
        <?php
        require INSTALL_PATH . 'application/views/GzFront/component/footer.php';
        ?>
        <?php
        if (!(isset($_COOKIE['acceptCookies']) || ACCEPT_COOKIES == 1)) {
            ?>
            <div class="cc_content">
                <div class="cc_wrapper">
                    <div class="cc_background"></div>
                    <div class="cc_dialog container py-3">
                        <form id="acceptCookiesFrmId" action="" method="post">
                            <div class="row">
																												   
                                <input type="hidden" name="acceptCookies" value="1" />
                                <div class="col-12 col-md-6 col-lg-8">
                                    <div class="cc_title">
                                        <?php echo __('website_uses_cookies'); ?>
                                    </div>
                                    <div class="cc_text mb-2">
                                        <?php echo __('website_txt_cookies'); ?>
                                    </div>
                                    <div class="cc_checkboxes mb-2 mb-md-0" style="display: none;">
                                        <input type="checkbox" id="necessary" value="necessary" name="necessary" disabled="" checked="checked">
                                        <label for="necessary" class="mb-0 ml-3"> <?php echo __('necessary_cookies'); ?></label><br>
                                        <input type="checkbox" id="analytics" value="analytics" name="analytics" checked="checked">
                                        <label for="analytics" class="mb-0 ml-3"> <?php echo __('analytics'); ?></label><br>
                                        <input type="checkbox" id="marketing" value="marketing" name="marketing" checked="checked">
                                        <label for="marketing" class="mb-0 ml-3"> <?php echo __('marketing'); ?></label><br>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 col-lg-4 d-flex align-items-center flex-column">
																																																																	   
                                    <button id="setCookies" class="btn btn-block btn-primary" data-btn-txt="<?php echo __('accept_selection'); ?>"><?php echo __('accept_all'); ?></button>
                                    <button id="showSettings" class="btn btn-block btn-secondary mt-1" data-btn-txt="<?php echo __('hide_settings'); ?>"><?php echo __('show_settings'); ?></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
																																		 
																   
											   
												  
																											 
																											   
									 
							  
												
																															 
																																																																
																																																																									 
																																																																																																						  
																																																																										 
																																													
								  
																							  
															
																	 
																																																																																	 
													 
												 
																							
										 
																																													
																																																																																																																		 
										  
																																															
																	
																		 
																				 
														
																		 
																																																					 
														 
														
																		   
																		 
														 
														
																			  
															 
																																																		  
															  
														 
													 
												  
											  
										  
									  
															
																	 
																																																																																	 
													  
												 
										 
																																													 
																																																																																																																		  
										  
																																														 
																	
																																																																																																																				   
											  
										  
									  
															
																	 
																																																																																	 
													 
												 
																											  
																																																																																																																	
											  
										 
																																													 
																																																																																																														 
										  
																																															
																	
																		 
																																																																	  
																					 
															
																			 
																			  
															 
															
																			   
																			   
															 
															
																				  
																																																																																																																														   
															 
														 
																					 
															
																			 
																		  
															 
															
																			   
																							
															 
															
																				  
																																																																																																																																																																																																																																																																					
															 
														 
																					 
															
																			 
																		   
															 
															
																			   
																			
															 
															
																				  
																																																																																																																																																																																																																																																																												  
															 
														 
																					 
															
																			 
																				
															 
															
																			   
																			   
															 
															
																				  
																																																																									   
																  
															 
														 
																					 
															
																			 
																			
															 
															
																			   
																							
															 
															
																				  
																																																														   
															 
														 
													  
												  
											  
										  
									  
															
																	 
																																																																																																							 
													   
												 
										 
																																													 
																																																																																																														 
										  
																																															  
																	
																																																																																																																				   
											  
										  
									  
															
																	 
																																																																																	 
												  
												 
										 
																																													 
																																																																						   
										  
																																														 
																	
																																																																																																																				   
											  
										  
									  
								  
							  
												  
																																																																																								
															   
									 
																																																																																						  
																		 
									 
																																																																																				 
																	 
									 
							  
						  
					  
				  
        <?php } ?>
    </body>
			
										  
												  
													

												   
														 
									
							   
										 
											   
											 
		   
			 
								 
																															

			  
			 
			
														  
													

							   
																					
			 

																  
			
													

																						 
											  
							   
									  
								  
		   
		 
												   

																						
											  
							   
									  
								  
		   
		 

												   

																						
											  
							   
									  
								  
		   
		 
											
																				 
																	 
								   
							   
		   
		 
																 
					  
		 
			 

</html>
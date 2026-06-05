$(document).ready(function(){
							slideNo();
							$(window).resize(slideNo);
						})
						function slideNo(){
					var x = window.matchMedia("screen and (max-width:767px)");
					var y = window.matchMedia("screen and (max-width:999px)");
						if (x.matches){
							$('#eclipse5').eclipse({
								margin: 20,
								slidesToShow:1,
								 countIndex: 1
							})
						}else if(y.matches){ 
							 $('#eclipse5').eclipse({
                                margin: 20,
                                slidesToShow: 2,
                                countIndex: 1
                            });
						}
						else{
							 $('#eclipse5').eclipse({
                                margin: 20,
                                slidesToShow: 3,
                                countIndex: 1
                            });
						}
					}
					
						
					
<div ng-app class="container-fluid pad1rem">
				
				<p><button ng-click="onetime()" class="btn">One Time</button> <button class="btn">Monthly</button></p>
				<div class="input-group mb-3">
				<div class="input-group-prepend">
				<span class="input-group-text ">$</span>
				</div>
				<input type="text"ng-model="dprice"class="form-control" aria-label="Amount (to the nearest dollar)">
				<div class="input-group-append">
					<span class="input-group-text">USD</span>
				</div>
				</div>
				<p><button class="btn col-12 fbbkg">DONATE ${{dprice}} {{duration}}</button></p>
				<script type="text/javascript">
				var app = angular.module('donate', []);
				app.controller('basicCntrl',
				function($scope) {
					$scope.duration = "l";
					$scope.ontime = function{} {
						this.onetime = 'OneTime';
					}
				});
				</script>
				</div>
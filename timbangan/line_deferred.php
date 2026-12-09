<?php
	include "connection.php";
	
	function getDay(){
		$query 	= "select 	date_format(h.created_at,'%d-%m-%Y') as day_execution,
							date_format(h.created_at,'%Y-%m-%d') as day_execution_sort
					from 	weighing w
							join merchant m on w.merchant_id = m.merchant_id
							join unpaid_invoice_details d on d.weighing_id = w.weighing_id
							join unpaid_invoices h on h.id = d.unpaid_invoice_id
					where 	w.merchant_id = m.merchant_id 
							AND m.merchant_status = 'Aktif' 
							and (w.date_pay > CURDATE() || w.date_pay is NULL) and
							w.weighing_sts != 'Batal' and
							COALESCE(w.weighing_sts2, '') NOT IN ('Dipecah', 'Digabung') and
							w.weighing_sts6 = 'Ditangguhkan'
					group by day_execution order by day_execution_sort desc limit 7";
		$data=mysql_query($query);
		$string="'";
		$counter=0;
		while($row=mysql_fetch_array($data)){
			if($counter!=0){
				$string="','".$string;
			}
			$string=$row['day_execution'].$string;
			$counter++;
		}
		return "'".$string;
	}
	function getTotal(){
		$query 	= "select 	sum(w.cost_tonase) as total,
							date_format(h.created_at,'%d-%m-%Y') as day_execution,
							date_format(h.created_at,'%Y-%m-%d') as day_execution_sort
					from 	weighing w
							join merchant m on w.merchant_id = m.merchant_id
							join unpaid_invoice_details d on d.weighing_id = w.weighing_id
							join unpaid_invoices h on h.id = d.unpaid_invoice_id
					where 	w.merchant_id = m.merchant_id 
							AND m.merchant_status = 'Aktif' 
							and (w.date_pay > CURDATE() || w.date_pay is NULL) and
							w.weighing_sts != 'Batal' and
							COALESCE(w.weighing_sts2, '') NOT IN ('Dipecah', 'Digabung') and
							w.weighing_sts6 = 'Ditangguhkan'
					group by day_execution order by day_execution_sort desc limit 7";
		$data=mysql_query($query);
		$string="";
		$counter=0;
		while($row=mysql_fetch_array($data)){
			if($counter!=0){
				$string=",".$string;
			}
			$string=$row['total'].$string;
			$counter++;
		}
		return "".$string;
	}
?>
<script type="text/javascript">
	(function($){ // encapsulate jQuery
		$(function () {
			$('#revenue2').highcharts({
				chart: {
					type: 'spline'
				},
				title: {
					text: 'Tagihan Tidak Terbayar',
					x: -20 //center
				},
				xAxis: {
					categories: [<?php echo getDay(); ?>]
				},
				yAxis: {
					min: 0,
					labels: {
						formatter: function() {
							return (Math.abs(this.value) / 1000000) + ' Juta';
						},
						style: {
							color: 'rgba(119, 119, 119, 1)'
						}
					},
					title: {
						text: ' Rupiah'
						//enabled : false
					}
				},
				plotOptions: {
					line: {
						dataLabels: {
							enabled: false
						},
						enableMouseTracking: true
					},
					column: {
						dataLabels: {
							enabled: false
						},
						enableMouseTracking: true,
						pointWidth: 20
					},
					series: {
						allowPointSelect: true,
						point: {
							events: {
								click: function() {
									//alert(this.category+' / '+ this.x +' was last selected');
									callTonase(this.category);
									/*var str = this.category;
									//nres = (this.category).substring(2, 2);
									var x = str.substring(1,3);
									callDetailDay(x);
									//alert(x);*/
									
									/*var str = this.category;
									var day = str.substring(1,11);
									callDaySales(this.category);*/
								}
							}
						}
					}
				},
				legend: {
					layout: 'vertical',
					align: 'right',
					verticalAlign: 'top',
					x: -3,
					y: 15,
					floating: true,
					borderWidth: 1,
					backgroundColor: ((Highcharts.theme && Highcharts.theme.legendBackgroundColor) || '#FFFFFF'),
					shadow: true
				},
				tooltip: {
					crosshairs: true,
					shared: true,
					valueSuffix: ' Rupiah'
				},
				credits: {
					enabled: false
				},
				series: [{
					name: 'Total Tagihan',
					marker: {
						symbol: 'circle'
					},
					data: [<?php echo getTotal(); ?>]

				}]
			});
		});
	})(jQuery);
</script>
<div class="panel panel-primary">
	<div class="panel-body">
		<div id="revenue2" style="width: 100%; max-width: 1000px; height: 300px; margin: 0 auto"></div>
	</div>
</div>
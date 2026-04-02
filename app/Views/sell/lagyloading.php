<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<style>
#postList{ margin-bottom:20px; }
.list-item {
    background-color: #F1F1F1;
    margin: 5px 15px 2px;
    padding: 2px;
    font-size: 14px;
    line-height: 1.5;
    height: 120px;
}
.list-item h4 {
    color: #0074a2;
    margin-left: 10px;
}
.load-more {
    margin: 15px 25px;
    cursor: pointer;
    padding: 10px 0;
    text-align: center;
    font-weight:bold;
}
</style>
<div id="postList">
<?php
$db = \Config\Database::connect();
// Include the database configuration file

// Get records from the database
$queryproduct = $db->query("SELECT * FROM product ORDER BY product_id DESC LIMIT 5");

// echo $queryproduct->getNumRows();
// die;
$totalcountdata = count($queryproduct->getResult());
if($totalcountdata>0){

   foreach($queryproduct->getResultArray() as $row){
        $postID = $row["product_id"];
?>
    <div class="list-item"><h4><?php echo $row['product_name']; ?></h4></div>
<?php } ?>
    <div class="load-more" lastID="<?php echo $postID; ?>" style="display: none;">
        <img src="http://demos.codexworld.com/load-data-on-page-scroll-jquery-ajax-php-mysql/loading.gif"/>
    </div>
<?php } ?>
</div>

<script type="text/javascript">
$(document).ready(function(){
    $(window).scroll(function(){
		var lastID = $('.load-more').attr('lastID');
		//alert($(window).height());
        if(($(window).scrollTop() == $(document).height() - $(window).height()) && (lastID != 0)){
			//	alert(lastID);
			$.ajax({
                type:'POST',
                url: "<?php echo base_url('Sell/lagyloadingAjax/'); ?>"+lastID,
               // data:'id='+lastID,
                beforeSend:function(){
                    $('.load-more').show();
                },
                success:function(html){
                    $('.load-more').remove();
                    $('#postList').append(html);
                }
            });
        }
    });
});
</script>

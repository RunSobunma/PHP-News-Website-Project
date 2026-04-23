<?php include('header.php'); 
    $get_id = $_GET['id'];
    $get_category = $_GET['category'];
    get_view($get_id);
    $sql = "SELECT * FROM `dbnews` AS B INNER JOIN `dbuser` AS A ON B.post_by = A.id WHERE B.id = '$get_id'";
    $result = $connection -> query($sql);
    $row = mysqli_fetch_assoc($result);
?>
<main class="news-detail">
    <section>
        <div class="container">
            <div class="row">
                <div class="col-8">
                    <div class="main-news">
                        <div class="thumbnail">
                            <img width="730px" height="415px" src="../admin/assets/news_image/<?php echo $row['thumbnail']?>">
                        </div>
                        <div class="detail">
                            <h3 class="title"><?php echo $row['title'] ?></h3>
                            <div class="date">Post By : <?php echo $row['name'] ?></div>
                            <div class="date"><?php echo $row['created_at'] ?> , <?php echo $row['viewer'] ?>view</div>
                            <div class="description">
                                <?php echo $row['description'] ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="relate-news">
                        <h3 class="main-title">Related News</h3> 
                        <?php get_relate_news($get_id , $get_category) ?>
                        
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<?php include('footer.php'); ?>
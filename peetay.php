    <?php
    $fullname  = "นายเอกราช ลุนณี";
    $grade     = "มัธยมศึกษาปีที่ 6";
    $classroom = "6/8";
    $number    = "27";
    $address   = "49 ถนนพุทธบูชา แขวงบางมด เขตจอมทอง กรุงเทพฯ 10150";
    $education = "โรงเรียนบางปะกอกวิทยาคม";
    ?>

    <div class="profile-card">
        <h2>ประวัตินักเรียน</h2>
        
        <p><strong>ชื่อ-สกุล:</strong> <?php echo $fullname; ?></p>
        <p><strong>ระดับชั้น:</strong> <?php echo $grade; ?> &nbsp;&nbsp; <strong>ห้องเรียน:</strong> <?php echo $classroom; ?></p>
        <p><strong>เลขที่:</strong> <?php echo $number; ?></p>
        <p><strong>ที่อยู่:</strong> <?php echo $address; ?></p>
        <p><strong>ประวัติการศึกษา:</strong> <?php echo $education; ?></p>
    </div>
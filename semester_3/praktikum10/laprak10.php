<!-- <!DOCTYPE html>
<html>
    <body>
        <ul>
            <?php for ($i = 1; $i <10; $i++) : ?>
                <li>List ke- <?= $i ?></li>
            <?php endfor; ?>
        </ul>
    </body>
</html> -->

<?php
    $nilai = 77;
    if ($nilai > 90 ){$grade = "A+";}
    elseif($nilai > 80){$grade = "A";}
    elseif($nilai > 70){$grade = "B+";}
    elseif($nilai > 60){$grade = "B";}
    elseif($nilai > 50){$grade = "C+";}
    elseif($nilai > 40){$grade = "C";}
    elseif($nilai > 30){$grade = "D";}
    elseif($nilai > 20){$grade = "E";}
    else {$grade = "F";}

    echo "<p>Nilai anda : $nilai<p>";
    echo "<p>Grade : $grade<p>";
?>
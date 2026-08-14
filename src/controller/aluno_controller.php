<?php
include __dir__ . "/../../vendor/";


    use App\model\Aluno;
    $aluno = new Aluno();
    
    var dump($aluno)>

    header("Location: http://localhost:9898/view/AlunoView.php");
<?php

require_once MODELS_PATH . 'App.model.php';

class FaqsPageModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_faqs_page';
    
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'main_title', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'sub_title', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'title_1', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'title_2', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'title_3', 'type' => 'varchar', 'default' => ':NULL'),
        
        array('name' => 'c_question_1', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'c_answer_1', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'c_question_2', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'c_answer_2', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'c_question_3', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'c_answer_3', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'c_question_4', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'c_answer_4', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'c_question_5', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'c_answer_5', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'c_question_6', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'c_answer_6', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'c_question_7', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'c_answer_7', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'c_question_8', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'c_answer_8', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'c_question_9', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'c_answer_9', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'c_question_10', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'c_answer_10', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'c_question_11', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'c_answer_11', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'c_question_12', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'c_answer_12', 'type' => 'text', 'default' => ':NULL'),
        
        array('name' => 'b_question_1', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'b_answer_1', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'b_question_2', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'b_answer_2', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'b_question_3', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'b_answer_3', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'b_question_4', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'b_answer_4', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'b_question_5', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'b_answer_5', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'b_question_6', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'b_answer_6', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'b_question_7', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'b_answer_7', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'b_question_8', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'b_answer_8', 'type' => 'text', 'default' => ':NULL'),
        
        array('name' => 'a_question_1', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'a_answer_1', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'a_question_2', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'a_answer_2', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'a_question_3', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'a_answer_3', 'type' => 'text', 'default' => ':NULL'),        
        array('name' => 'meta_title', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'meta_description', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'noindex', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'nofollow', 'type' => 'varchar', 'default' => ':NULL'),
        
        array('name' => 'created', 'type' => 'varchar', 'default' => ':NULL')
    );
}

?>
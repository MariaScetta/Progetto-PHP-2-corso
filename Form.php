<?php
class Form{
    private $id;
    private $name;
    private $action;
    private $method;
    public function __construct($id, $name, $action, $method){
        $this->id = $id;
        $this->name = $name;
        $this->action = $action;
        $this->method = $method;
    }
    public function creaForm(){
        $strHtml = '<form id="'.$this->id.'" name="'.$this->name.'" action="'.$this->action.'" method="'.$this->method.'">';
        return $strHtml;
    }
    public function chiudiForm(){
        $strHtml = '</form>';
        return $strHtml;
    }
    public function creaInput($cssClass, $label, $nome, $type, $value, $placeholder='') {
        /* text, password, email, tel, number, search */
        $strHtml = '<div class="'.$cssClass.'">';
        $strHtml .= '<label for="'.$nome.'">'.$label.'</label>';
        $strHtml .= '<input type="'.$type.'" id="'.$nome.'" name="'.$nome.'" value="'.$value.'" placeholder="'.$placeholder.'" class="form-control">';
        $strHtml .= '</div>';
        return $strHtml;
    }
    public function creaInputHidden($nome, $value='') {
        /* hidden */
        $strHtml = '<input type="hidden" id="'.$nome.'" name="'.$nome.'" value="'.$value.'">';
        return $strHtml;
    }
    public function creaTextarea($cssClass, $label, $nome, $value='') {
        /* textarea */
        $strHtml = '<div class="'.$cssClass.'">';
        $strHtml .= '<label for="'.$nome.'">'.$label.'</label>';
        $strHtml .= '<textarea id="'.$nome.'" name="'.$nome.'" class="form-control">'.$value.'</textarea>';
        $strHtml .= '</div>';
        return $strHtml;
    }
    public function creaSelect($elemento,  $nome, $label, $sessoF, $sessoM, $value='') {
        /* select */
        /*$sql = 'SELECT sesso FROM utenti ';
        $result = $db->prepare($sql);
        $result->execute();*/
        $strHtml = '<div>';
        $strHtml .= '<label for="'.$nome.'">'.$label.'</label>';
        $strHtml .= '<select id="'.$nome.'" name="'.$nome.'" class="form-control">';
        if($elemento !== 'M'){
            $strHtml .=  '<option value="'.$sessoM.'"selected>F</option>
                          <option value="'.$sessoF.'">M</option>';
        } else{
            $strHtml .=  '<option value="'.$sessoF.'" selected>M</option>
                          <option value="'.$sessoM.'">F</option>';
        }
        
        
        
        $strHtml .= '</select>';
        $strHtml .= '</div>';
        return $strHtml;
    }
    public function creaInputSubmit($cssClass, $value) {
        /* submit */
        $strhtml = '<button class="'.$cssClass.'" type="submit">'.$value.'</button>';
        return $strhtml;
    }
    /*select*/
}

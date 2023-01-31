<?php


namespace App\Libraries;


use App\Models\Item;
use Illuminate\Support\Str;

class TBI
{
    public $mod_version = '2.2.3';

    private $unicid;
    private $params;
    /**
     * @var Item
     */
    private $item;
    private $prod_categories;
    private $manufacturer_id;
    /**
     * @var bool
     */
    public $is4m;
    /**
     * @var bool
     */
    public $is4m_pv;
    /**
     * @var bool
     */
    public $is6m;
    /**
     * @var bool
     */
    public $is6m_pv;
    /**
     * @var bool
     */
    public $is9m;
    /**
     * @var bool
     */
    public $is9m_pv;
    /**
     * @var int
     */
    private $tpurcent;
    /**
     * @var float|int
     */
    private $vnoska;
    /**
     * @var string
     */
    private $tbi_btn_color;
    /**
     * @var bool
     */
    public $is5m;
    /**
     * @var bool
     */
    public $is5m_pv;

    public function __construct(Item $item)
    {
        $this->unicid = config('website.unicid');
        $this->item = $item;
        $this->prod_categories = null;
        $this->manufacturer_id = null;
        $this->setParams();
        $this->is4m = $this->getIsM('4m', '4m');
        $this->is4m_pv = $this->getIsM('4m_pv', '4m');
        $this->is5m = $this->getIsM('5m', '5m');
        $this->is5m_pv = $this->getIsM('5m_pv', '5m');
        $this->is6m = $this->getIsM('6m', '6m');
        $this->is6m_pv = $this->getIsM('6m_pv', '6m');
        $this->is9m = $this->getIsM('9m', '9m');
        $this->is9m_pv = $this->getIsM('9m_pv', '9m');
        $this->setPercent();
        $this->setVnoska();
        $this->setBtnColor();
    }

    private function setParams()
    {
        $unicid = config('website.unicid');
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, 'https://tbibank.support/function/getparameters.php?cid='.$unicid);
        $paramstbi = json_decode(curl_exec($ch), true);
        curl_close($ch);

        $this->params = $paramstbi;
    }

    private function isProductInCategories(array $categories_id = [], array $prod_categories_id = [])
    {
        if ($categories_id[0] != ""){
            if ($prod_categories_id[0] != 0){
                foreach ($prod_categories_id as $prod_category_id){
                    if (in_array($prod_category_id,$categories_id)){
                        return true;
                    }
                }
            }
        }
        return false;
    }

    private function getIsM($key1, $key2)
    {
//        dd($this->params);
        $product_id = $this->item->id;
        $product_price = $this->item->getFinalPrice();
        if (is_array($this->params) && array_key_exists('tbi_'.$key1, $this->params) && $this->params['tbi_'.$key1] == "Yes"){
            if (is_numeric($product_id)){
                $categories = explode('_', $this->params['tbi_'.$key2.'_categories']);
                if ($this->isProductInCategories($categories, $this->prod_categories)){
                    $ism = true;
                }else{
                    $manufacturers = explode('_', $this->params['tbi_'.$key2.'_manufacturers']);
                    if (($this->manufacturer_id != null) && in_array($this->manufacturer_id, $manufacturers)){
                        $ism = true;
                    }else{
                        if ((doubleval($this->params['tbi_'.$key2.'_min']) <= $product_price) && ($product_price <= doubleval($this->params['tbi_'.$key2.'_max']))){
                            $ism = true;
                        }else{
                            $ism = false;
                        }
                    }
                }
            }else{
                $ism = false;
            }
        }else{
            $ism = false;
        }

        return $ism;
    }

    private function setPercent()
    {
        $paramstbi = $this->params;
        $tpurcent = 12;
        if ($paramstbi['tbi_purcent_default'] == 1){
            $tpurcent = 3;
        }
        else if ($paramstbi['tbi_purcent_default'] == 2){
            $tpurcent = 4;
        }
        else if ($paramstbi['tbi_purcent_default'] == 3){
            $tpurcent = 6;
        }
        else if ($paramstbi['tbi_purcent_default'] == 4){
            $tpurcent = 9;
        }
        else if ($paramstbi['tbi_purcent_default'] == 5){
            $tpurcent = 12;
        }
        else if ($paramstbi['tbi_purcent_default'] == 6){
            $tpurcent = 15;
        }
        else if ($paramstbi['tbi_purcent_default'] == 7){
            $tpurcent = 18;
        }
        else if ($paramstbi['tbi_purcent_default'] == 8){
            $tpurcent = 24;
        }
        else if ($paramstbi['tbi_purcent_default'] == 9){
            $tpurcent = 30;
        }
        else if ($paramstbi['tbi_purcent_default'] == 10){
            $tpurcent = 36;
        }
        // схема 10+1
        else if ($paramstbi['tbi_purcent_default'] == 11){
            $tpurcent = 10;
        }
        // схема 10+1
        // схема 8-1
        else if ($paramstbi['tbi_purcent_default'] == 12){
            $tpurcent = 7;
        }
        // схема 8-1
        // схема 13-2
        else if ($paramstbi['tbi_purcent_default'] == 13){
            $tpurcent = 11;
        }
        // схема 13-2
        // схема 12-5
        else if ($paramstbi['tbi_purcent_default'] == 14){
            $tpurcent = 14;
        }

        $this->tpurcent = $tpurcent;
    }

    public function getTpurcent()
    {
        return $this->tpurcent;
    }

    private function setVnoska()
    {
        $paramstbi = $this->params;
        $tpurcent = $this->tpurcent;
        $product_price = $this->item->getFinalPrice();
        if (($paramstbi['tbi_purcent_default'] == 11) || ((($paramstbi['tbi_purcent_default'] == 2) && (($paramstbi['tbi_4m'] == "Yes") || ($paramstbi['tbi_4m_pv'] == "Yes"))) || (($paramstbi['tbi_purcent_default'] == 3) && (($paramstbi['tbi_6m'] == "Yes") || ($paramstbi['tbi_6m_pv'] == "Yes"))) )){
            $oskapiavane_12 = 0.015;
            $vnoska = $product_price / $tpurcent;
        }else{
            if ($paramstbi['tbi_purcent_default'] == 14){
                $oskapiavane_12 = 0.0198;
                $vnoska = (($product_price - ($product_price * 0.10)) * (1 + $oskapiavane_12 * 12)) / 12;
            }else{
                $meseci = "tbi_" . $tpurcent . "m_purcent";
                $oskapiavane_12 = 0.015;
                if ($paramstbi["$meseci"]){
                    if (is_numeric($paramstbi["$meseci"])){
                        $oskapiavane_12 = $paramstbi["$meseci"] / 100;
                    }
                }
                $vnoska = ($product_price * (1 + $oskapiavane_12 * $tpurcent)) / $tpurcent;
            }
        }

        $this->vnoska = $vnoska;
    }

    private function setBtnColor()
    {
        $paramstbi = $this->getParams();
        $tbi_btn_color = '#e55a00;';
        if ($paramstbi['tbi_btn_theme'] == 'tbi'){
            $tbi_btn_color = '#e55a00;';
        }
        else if ($paramstbi['tbi_btn_theme'] == 'tbi2'){
            $tbi_btn_color = '#00368a;';
        }
        else if ($paramstbi['tbi_btn_theme'] == 'tbi3'){
            $tbi_btn_color = '#2b7953;';
        }
        else if ($paramstbi['tbi_btn_theme'] == 'tbi4'){
            $tbi_btn_color = '#848789;';
        }

        $this->tbi_btn_color = $tbi_btn_color;
    }

    public function getParams()
    {
        return $this->params;
    }

    public function showSpanTitle()
    {
        return ($this->params['tbi_zaglavie'] != '' || $this->params['tbi_opisanie'] != '' || $this->params['tbi_product'] != '');
    }

    public function showTbi()
    {
        return ($this->params['tbi_status'] == 'Yes' && ($this->getPrice()  > $this->params['tbi_minstojnost']));
    }

    public function showTable()
    {
        return $this->params['tbi_vnoska'] == 'Yes';
    }

    public function showDescription()
    {
        return ($this->params['tbi_zaglavie'] != '' || $this->params['tbi_opisanie'] != '' || $this->params['tbi_product'] != '');
    }

    public function getDescription()
    {
        return $this->params['tbi_zaglavie'] . ' ' . $this->params['tbi_opisanie'] . ' ' . $this->params['tbi_product'];
    }

    public function isZeroInterest()
    {
        return (($this->is4m || $this->is4m_pv) && $this->params['tbi_purcent_default'] == 2) || (($this->is6m || $this->is6m_pv) && $this->params['tbi_purcent_default'] == 3) || (($this->is9m || $this->is9m_pv) && $this->params['tbi_purcent_default'] == 4);
    }

    public function getButtonPosition()
    {
        return $this->params['tbi_button_position'];
    }

    public function getVnoska()
    {
        return number_format($this->vnoska, 2, '.', '');
    }

    public function getBtnColor()
    {
        return $this->tbi_btn_color;
    }

    public function getProductQuantity()
    {
        return 1;
    }

    public function getPrice()
    {
        return $this->item->getFinalPrice();
    }

    public function getTheme()
    {
        return $this->params['tbi_theme'];
    }

    public function getIs101()
    {
        return ($this->params['tbi_pokazi'] & 1024);
    }

    public function getIs81()
    {
        return ($this->params['tbi_pokazi'] & 2048);
    }

    public function getIs112()
    {
        return ($this->params['tbi_pokazi'] & 4096);
    }

    public function getIs13()
    {
        return ($this->params['tbi_pokazi'] & 8192);
    }

    public function getIsTaksaString()
    {
        if ($this->params['tbi_taksa_categories'] != ""){
            $cats = explode('_', $this->params['tbi_taksa_categories']);
            if ($this->isProductInCategories($cats, $this->prod_categories)){
                $isTaksa = 'Yes';
            }else{
                $isTaksa = 'No';
            }
        }else{
            $isTaksa = 'Yes';
        }

        return $isTaksa;
    }

    public function getItemId()
    {
        return $this->item->id;
    }

    public function getItemName()
    {
        return Str::replace('\'', ' ', $this->item->name);
    }

    public function isMobile()
    {
        $useragent = request()->server('HTTP_USER_AGENT');
        if(preg_match('/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows (ce|phone)|xda|xiino/i',$useragent)||preg_match('/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i',substr($useragent,0,4))){
            return true;
        }

        return false;
    }

    public function getPicture()
    {
        if ($this->params['tbi_purcent_default'] == 2 || $this->params['tbi_purcent_default'] == 3 || $this->params['tbi_purcent_default'] == 4){
            $tbi_picture = 'https://tbibank.support/calculators/assets/img/tbim10.png';
        }else{
            $tbi_picture = 'https://tbibank.support/calculators/assets/img/tbim' . $this->params['tbi_container_reklama'] . '.png';
        }

        return $tbi_picture;
    }
}

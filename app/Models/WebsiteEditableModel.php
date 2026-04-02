<?php

namespace App\Models;

use CodeIgniter\Model;

class WebsiteEditableModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function homeFunction($data)
    {
        return $this->db->table('web_menu')
                        ->where('id', 10)
                        ->update(['home' => $data]);
    }

    public function gettingDataMenuEditable($id)
    {
        return $this->db->table('web_menu')
                        ->where('id', $id)
                        ->get()
                        ->getFirstRow();
    }

    public function updateData($data = '', $tableName = '', $cond = '')
    {
        return $this->db->table($tableName)
                        ->where($cond)
                        ->update($data);
    }

    public function gettingDataBannerTable($id)
    {
        return $this->db->table('web_banner')
                        ->where('id', $id)
                        ->get()
                        ->getFirstRow();
    }

    public function gettingDataServiceTable($id)
    {
        return $this->db->table('web_service')
                        ->select('web_service.*, web_servicetype.name')
                        ->join('web_servicetype', 'web_servicetype.id = web_service.servicetype', 'LEFT')
                        ->where('web_service.id', $id)
                        ->get()
                        ->getFirstRow();
    }

    public function gettingDataServiceCatTable($id)
    {
        return $this->db->table('web_servicetype')
                        ->where('id', $id)
                        ->get()
                        ->getFirstRow();
    }

    public function gettingGalleryAlbumDataTable($id)
    {
        return $this->db->table('web_album')
                        ->where('id', $id)
                        ->get()
                        ->getFirstRow();
    }

    public function gettingDataBlogTable($id)
    {
        return $this->db->table('web_blog')
                        ->where('id', $id)
                        ->get()
                        ->getFirstRow();
    }

    public function gettingDatagalleryTable($id)
    {
        return $this->db->table('web_gallery')
                        ->select('web_gallery.*, web_album.title as album_name')
                        ->join('web_album', 'web_album.id = web_gallery.album_id', 'LEFT')
                        ->where('web_gallery.id', $id)
                        ->get()
                        ->getFirstRow();
    }

    public function gettingDataAlbumTable($id)
    {
        return $this->db->table('web_album')
                        ->where('id', $id)
                        ->get()
                        ->getFirstRow();
    }

    public function gettingDataAboutTable($id)
    {
        return $this->db->table('web_about')->get()->getFirstRow();
    }

    public function gettingDataFooterNavTable($id)
    {
        return $this->db->table('web_menu')->get()->getFirstRow();
    }

    public function gettingDataFooterAddressTable($id)
    {
        return $this->db->table('web_contact')->get()->getFirstRow();
    }

    public function gettingDatafooterConfigurationTable($id)
    {
        return $this->db->table('web_footer_configuation')
                        ->where('id', $id)
                        ->get()
                        ->getFirstRow();
    }

    public function gettingDataFooterMapTable($id)
    {
        return $this->db->table('web_contact')->get()->getFirstRow();
    }

    public function gettingDataOurExpertTable($id)
    {
        return $this->db->table('web_expert')
                        ->where('id', $id)
                        ->get()
                        ->getFirstRow();
    }

    public function gettingDataTestimonialTable($id)
    {
        return $this->db->table('web_testimonial')
                        ->where('id', $id)
                        ->get()
                        ->getFirstRow();
    }

    public function gettingDataMissionTable($id)
    {
        return $this->db->table('web_mission_vision')
                        ->where('id', $id)
                        ->get()
                        ->getFirstRow();
    }

    public function gettingDataVisionTable($id)
    {
        return $this->db->table('web_mission_vision')
                        ->where('id', $id)
                        ->get()
                        ->getFirstRow();
    }

    public function gettingDataPrivacyTable($id)
    {
        return $this->db->table('web_privacy')
                        ->where('id', $id)
                        ->get()
                        ->getFirstRow();
    }

    public function gettingDataClientsTable($id)
    {
        return $this->db->table('web_client')
                        ->where('id', $id)
                        ->get()
                        ->getFirstRow();
    }

    public function gettingDataHomeVideoTable($id)
    {
        return $this->db->table('web_video')->get()->getFirstRow();
    }

    public function gettingDataStatisticalTitleTable($id)
    {
        return $this->db->table('statistical_growth')->get()->getFirstRow();
    }

    public function gettingDataStatisProjectTable($id)
    {
        return $this->db->table('statistical_growth')->get()->getFirstRow();
    }

    public function gettingDataStatisClientsTable($id)
    {
        return $this->db->table('statistical_growth')->get()->getFirstRow();
    }

    public function gettingDataStatisAwardTable($id)
    {
        return $this->db->table('statistical_growth')->get()->getFirstRow();
    }

    public function gettingDataStatisCoffeeCupsTable($id)
    {
        return $this->db->table('statistical_growth')->get()->getFirstRow();
    }

    public function gettingDataCustomTitleTable($id)
    {
        return $this->db->table('title_custom')->get()->getFirstRow();
    }

    public function gettingDataAlbumAllData($id)
    {
        return $this->db->table('web_album')
                        ->where('id', $id)
                        ->get()
                        ->getFirstRow();
    }

    public function gettingDataPortfolioTable($id)
    {
        return $this->db->table('web_portfolio')
                        ->where('id', $id)
                        ->get()
                        ->getFirstRow();
    }

    public function gettingDataWorkTable($id)
    {
        return $this->db->table('web_workprocess')
                        ->where('id', $id)
                        ->get()
                        ->getFirstRow();
    }

    public function gettingDataSliderTable($id)
    {
        // Table name 'web_' in original code looks like a mistake or incomplete
        return $this->db->table('web_')
                        ->where('id', $id)
                        ->get()
                        ->getFirstRow();
    }
}

<?php

namespace App\PDF;

use TCPDF;

class MyPdf extends TCPDF
{
    public function __construct()
    {
        parent::__construct();
    }

    protected $terms = 'terms';
    protected $lastPageTitle = 'Terms & Conditions';
    protected $lastPage = 0;
    protected $font = 'helvetica';
    protected $headFontSize = 20;
    protected $smallFontSize = 10;

    protected $logo = '';
    protected $name = '';
    protected $address = '';
    protected $gst = '';
    protected $website = '';
    protected $email = '';
    protected $phone = '';

    public function setHeaderText($companyData)
    {
        $this->logo = $companyData['logo'];
        $this->name = $companyData['name'];
        $this->address = $companyData['address'];
        $this->gst = $companyData['gst'];
        $this->website = $companyData['website'];
        $this->email = $companyData['email'];
        $this->phone = $companyData['phone'];
    }

    protected function setCustomHeader()
    {
        $this->SetFont($this->font, 'B', 20);

        // Set the desired width for the logo
        $desired_width = 30; // Adjust this value for the desired size
        $x_position = $this->getMargins()['left']; // Position at the left margin
        $y_position = 10; // Position at the top of the page

        // Get the logo image size
        $image_info = getimagesize($this->logo);
        $image_width = $image_info[0];
        $image_height = $image_info[1];

        // Calculate the proportional height based on the desired width
        $proportional_height = $desired_width * $image_height / $image_width;

        // Display the image
        $this->Image($this->logo, $x_position, $y_position, $desired_width, $proportional_height, 'PNG', '', 'T', false, 300, '', false, false, 0, false, false, false);

        $this->SetFont($this->font, 'B', $this->smallFontSize);

        // Calculate the center position for the heading
        $page_width = $this->getPageWidth();
        $center_x = $page_width / 2;

        $this->SetXY($center_x - 50, $y_position); // Center the heading
        $this->Cell(100, 10, $this->title, 0, 0, 'C');

        $this->SetFont($this->font, '', $this->headFontSize);
        $subject_y_position = $y_position + 7;
        $this->SetXY($center_x - 50, $subject_y_position);
        $this->SetTextColor(255, 0, 0);
        $this->Cell(100, 10, $this->subject, 0, 0, 'C');

        $this->SetTextColor(0, 0, 0);
        $this->SetFont($this->font, '', $this->smallFontSize);
        $addressPosition = $y_position + 15;
        $this->SetXY($center_x - 50, $addressPosition);
        $this->Cell(100, 10, $this->address, 0, 0, 'C');

        // Set the font and alignment for additional details
        $this->SetFont($this->font, '', 10); // Small font for details

        $this->SetTextColor(255, 0, 0);
        // Add details below the subject
        $details_y_position = $addressPosition + 7; // Start below the subject
        $details = [
            'Phone:' . $this->phone,
            "Email: $this->email, Website: $this->website",
            "GST NO: $this->gst"
        ];

        foreach ($details as $line) {
            $this->SetXY($center_x - 50, $details_y_position);
            $this->Cell(100, 10, $line, 0, 0, 'C');
            $details_y_position += 5; // Add spacing between lines
        }

        $this->SetTextColor(0, 0, 0);
    }

    private function setFirstPageHeadDetail()
    {
        $this->setCustomHeader();

        // Get the page width and calculate the position for the date
        $page_width = $this->getPageWidth();
        $right_x_position = $page_width - $this->getMargins()['right'] - 30; // Adjust the position for the right side

        // Set the font for the date (same as logo or small font)
        $this->SetFont($this->font, '', $this->smallFontSize);

        // Set the Y position to be the same as the logo or top of the page
        $date_y_position = 18; // Same as the logo Y position

        // Add the date on the right side of the page
        $this->SetXY($right_x_position, $date_y_position);
        $this->MultiCell(30, 10, "Date: 11-29-2024 06:58:18", 0, 'R');
    }

    private function setOtherPageHeadDetail()
    {
        $this->setCustomHeader();
    }


    public function Header()
    {
        if ($this->PageNo() === 1) {
            $this->setFirstPageHeadDetail(); // Increased spacing for the first page
        } else {
            $this->setOtherPageHeadDetail();
        }
    }

    public function Footer()
    {
        $this->SetFont($this->font, $this->smallFontSize);

        $this->SetY(-15);

        $this->SetLineWidth(0.1);
        $this->Line($this->getMargins()['left'], $this->GetY(), $this->getPageWidth() - $this->getMargins()['right'], $this->GetY());

        $this->Cell(208, 10, 'Page ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages(), 0, false, 'R');

        if ($this->lastPage == 1) {
            $this->SetTextColor(255, 0, 0);
            $this->SetFont($this->font, 'B', $this->headFontSize);
            $this->SetY(-35);
            $this->Cell(0, 10, $this->lastPageTitle, 0, false, 'C');

            $this->SetTextColor(0, 0, 0);
            $this->SetY(-25);
            $this->SetFont($this->font, '', $this->smallFontSize);
            $this->MultiCell(0, 5, $this->terms, 0, 'C');
        }
    }

    public function setTermsCondition($last = null, $terms)
    {
        $this->lastPage = $last;
        $this->terms = $terms;
    }
}

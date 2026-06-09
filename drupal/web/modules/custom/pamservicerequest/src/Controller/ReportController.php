<?php

/**
 * @file
 * A form to collect subscriptions to pam academy
 */

namespace Drupal\pamservicerequest\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Database\Database;
use Drupal\Component\Render\FormattableMarkup;
 use Drupal\pamservicerequest\Form\ReportFilterForm;
use Drupal\Core\Database\Query\PagerSelectExtender;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ReportController extends ControllerBase {

    protected function load(array $filters = [], $limit = 5)
    {
        try {

            $database = \Drupal::database();

            $select_query = $database->select('pamservicerequest','p');

            $select_query->leftJoin('users_field_data', 'u', 'p.uid = u.uid');

            $select_query->leftJoin('node_field_data', 'n', 'p.nid = n.nid');

            $select_query->addField('p', 'name');
            $select_query->addField('p', 'phone');
            $select_query->addField('p', 'email');
            $select_query->addField('p', 'company_name');
            $select_query->addField('p', 'segment');
            $select_query->addField('p', 'acting');
            $select_query->addField('p', 'country');
            $select_query->addField('p', 'state');
            $select_query->addField('p', 'city');
            $select_query->addField('p', 'description');
            $select_query->addField('p', 'document_path');
            $select_query->addField('n', 'title');

            // Aplica filtros na query.
            if (!empty($filters['start'])) {
              $start_date = strtotime($filters['start'] . ' 00:00:00');
              $select_query->condition('p.created', $start_date, '>=');
            }

            if (!empty($filters['end'])) {
              $start_date = strtotime($filters['end'] . ' 23:59:59');
              $select_query->condition('p.created', $start_date, '<=');
            }

            if (!empty($filters['country'])) {
              $select_query->condition('p.country', '%' . $database->escapeLike($filters['country']) . '%', 'LIKE');
            }

            if (!empty($filters['company_name'])) {
              $select_query->condition('p.company_name', '%' . $database->escapeLike($filters['company_name']) . '%', 'LIKE');
            }

            if (!empty($filters['segment'])) {
              $select_query->condition('p.segment', '%' . $database->escapeLike($filters['segment']) . '%', 'LIKE');
            }

            if (!empty($filters['acting'])) {
              $select_query->condition('p.acting', '%' . $database->escapeLike($filters['acting']) . '%', 'LIKE');
            }

            // Adiciona paginação.
            $pager_query = $select_query->extend(PagerSelectExtender::class)->limit($limit);

            $entries = $pager_query->execute()->fetchAll(\PDO::FETCH_ASSOC);


            return $entries;

        } catch (\Exception $e) {
            \Drupal::messenger()->addStatus(t('Unable to access the database at this time.'));

            return null;
        }
    }

    public function generateExcelReport() {
        // Get filter parameters from the query.
        $filters = \Drupal::request()->query->all();

        // Create a new Spreadsheet object.
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set column headers.
        $sheet->setCellValue('A1', 'Name');
        $sheet->setCellValue('B1', 'Phone');
        $sheet->setCellValue('C1', 'E-mail');
        $sheet->setCellValue('D1', 'Company');
        $sheet->setCellValue('E1', 'Segment');
        $sheet->setCellValue('F1', 'Acting');
        $sheet->setCellValue('G1', 'Country');
        $sheet->setCellValue('H1', 'State');
        $sheet->setCellValue('I1', 'City');
        $sheet->setCellValue('J1', 'Description');
        $sheet->setCellValue('K1', 'Document');


        // Fetch data for the report based on filters.

        $limit = isset($filters['limite']) && $filters['limite'] != '' ? $filters['limite'] : 10;

        $data = $this->load($filters, $limit); // Load data with applied filters.

        // Populate the sheet with data.
        $row = 2; // Start from the second row (after headers)
        foreach ($data as $entry) {
            $sheet->setCellValue('A' . $row, $entry['name']);
            $sheet->setCellValue('B' . $row, $entry['phone']);
            $sheet->setCellValue('C' . $row, $entry['email']);
            $sheet->setCellValue('D' . $row, $entry['company_name']);
            $sheet->setCellValue('E' . $row, $entry['segment']);
            $sheet->setCellValue('F' . $row, $entry['acting']);
            $sheet->setCellValue('G' . $row, $entry['country']);
            $sheet->setCellValue('H' . $row, $entry['state']);
            $sheet->setCellValue('I' . $row, $entry['city']);
            $sheet->setCellValue('J' . $row, $entry['description']);
            $sheet->setCellValue('k' . $row, $entry['document_path']);
            $row++;
        }

        // Create a writer and save the file.
        $writer = new Xlsx($spreadsheet);

        // Set the filename.
        $filename = 'pam_service_request_report.xlsx';

        // Set headers to trigger download.
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        // Save the file to output.
        $writer->save('php://output');
        exit;
    }

    public function report()
    {
        $content = [];

        $content['message'] = [
            '#markup' => t('Bellow is a list of Pam Service Request Form Subscriptions')
        ];

         // Constrói o formulário de filtro.
        $filter_form = \Drupal::formBuilder()->getForm(ReportFilterForm::class);
        $content['filter_form'] = $filter_form;

        // Captura os parâmetros de filtro da URL.
        $filters = \Drupal::request()->query->all();


        $headers = [
            t('Name'),
            t('Contato'),
            t('E-mail'),
            t('Empresa'),
            t('Segmento'),
            t('Atuação'),
            t('País'),
            t('Estado'),
            t('Cidade'),
            t('Descrição'),
            t('Documento'),
            t('Service'),
        ];

        // Define o limite de resultados por página (exemplo: 10).
        $limit = isset($filters['limite']) && $filters['limite'] != '' ? $filters['limite'] : 10;


        $table_rows = $this->load($filters, $limit);
        $normalized_rows = [];
        foreach ($table_rows as $row) {
          $href = trim((string) ($row['document_path'] ?? ''));
          $row['document_path'] = $href !== ''
            ? new FormattableMarkup('<a target="_blank" href=":link">@name</a>', [':link' => $href, '@name' => 'Anexo'])
            : '';
          array_push($normalized_rows, $row);
        }

        $content['table'] = [
            '#type' => 'table',
            '#header' => $headers,
            '#rows' => $normalized_rows,
            '#empty' => t('No entries available.'),
        ];

        // Adiciona o pager.
        $content['pager'] = [
          '#type' => 'pager',
        ];

        $url = \Drupal\Core\Url::fromRoute('pamservicerequest.excel_report', [], ['query' => $filters])->toString();

        $content['download_button'] = [
          '#markup' => '<a href="' . $url . '" class="button">Download Report</a>',
        ];

        $content['#cache']['max-age'] = 0;

        return $content;
    }
}

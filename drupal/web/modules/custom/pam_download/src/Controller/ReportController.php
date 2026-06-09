<?php

/**
 * @file
 * A form to collect subscriptions to pam academy
 */

namespace Drupal\pam_download\Controller;

  use Drupal\Core\Controller\ControllerBase;
  use Drupal\Core\Database\Database;
  use Drupal\pam_download\Form\ReportFilterForm;
  use Symfony\Component\HttpFoundation\Request;
  use Symfony\Component\HttpFoundation\StreamedResponse;
  use Drupal\Core\Database\Query\PagerSelectExtender;

  use PhpOffice\PhpSpreadsheet\Spreadsheet;
  use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ReportController extends ControllerBase {

    protected function load(array $filters = [], $limit = 5)
    {
        try {

            $database = \Drupal::database();

            $select_query = $database->select('pam_download','p');

            $select_query->join('users_field_data', 'u', 'p.uid = u.uid');

            $select_query->join('node_field_data', 'n', 'p.nid = n.nid');

            $select_query->addField('p', 'name');
            $select_query->addField('n', 'title');
            $select_query->addField('p', 'phone');
            $select_query->addField('p', 'email');
            $select_query->addField('p', 'company');
            $select_query->addField('p', 'segment');
            $select_query->addField('p', 'acting');
            $select_query->addField('p', 'city');
            $select_query->addField('p', 'state');
            $select_query->addField('p', 'country');
            $select_query->addField('p', 'download_name');
            $select_query->addField('p', 'download_type');
            $select_query->addField('p', 'created');

            // Aplica filtros na query.
            if (!empty($filters['start'])) {
              $start_date = strtotime($filters['start'] . ' 00:00:00');
              $select_query->condition('p.created', $start_date, '>=');
            }

            if (!empty($filters['end'])) {
              $start_date = strtotime($filters['end'] . ' 23:59:59');
              $select_query->condition('p.created', $start_date, '<=');
            }

            if (!empty($filters['module'])) {
              $select_query->condition('n.title', '%' . $database->escapeLike($filters['module']) . '%', 'LIKE');
            }
            if (!empty($filters['country'])) {
              $select_query->condition('p.country', '%' . $database->escapeLike($filters['country']) . '%', 'LIKE');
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

    public function generateExcelReport(): StreamedResponse {
        // Get filter parameters from the query.
        $filters = \Drupal::request()->query->all();

        // Create a new Spreadsheet object.
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set column headers.
        $sheet->setCellValue('A1', 'Name');
        $sheet->setCellValue('B1', 'Page');
        $sheet->setCellValue('C1', 'Phone');
        $sheet->setCellValue('D1', 'E-mail');
        $sheet->setCellValue('E1', 'Company');
        $sheet->setCellValue('F1', 'Segment');
        $sheet->setCellValue('G1', 'Acting');
        $sheet->setCellValue('H1', 'City');
        $sheet->setCellValue('I1', 'State');
        $sheet->setCellValue('J1', 'Country');
        $sheet->setCellValue('K1', 'Download');
        $sheet->setCellValue('L1', 'Type');
        $sheet->setCellValue('M1', 'Date');


        // Fetch data for the report based on filters.

        $limit = isset($filters['limite']) && $filters['limite'] != '' ? $filters['limite'] : 10;

        $data = $this->load($filters, $limit); // Load data with applied filters.

        // Populate the sheet with data.
        $row = 2; // Start from the second row (after headers)
        foreach ($data as $entry) {
            $sheet->setCellValue('A' . $row, $entry['name']);
            $sheet->setCellValue('B' . $row, $entry['title']);
            $sheet->setCellValue('C' . $row, $entry['phone']);
            $sheet->setCellValue('D' . $row, $entry['email']);
            $sheet->setCellValue('E' . $row, $entry['company']);
            $sheet->setCellValue('F' . $row, $entry['segment']);
            $sheet->setCellValue('G' . $row, $entry['acting']);
            $sheet->setCellValue('H' . $row, $entry['city']);
            $sheet->setCellValue('I' . $row, $entry['state']);
            $sheet->setCellValue('J' . $row, $entry['country']);
            $sheet->setCellValue('K' . $row, $entry['download_name']);
            $sheet->setCellValue('L' . $row, $entry['download_type']);
            $sheet->setCellValue('M' . $row, date('d/m/Y',$entry['created']));
            $row++;
        }

        // Create a writer and save the file.
        $writer = new Xlsx($spreadsheet);

        // Set the filename.
        $filename = 'pam_download_report.xlsx';

        $response = new StreamedResponse(function () use ($writer) {
            $writer->save('php://output');
        });
        $response->headers->set('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $filename . '"');
        $response->headers->set('Cache-Control', 'max-age=0');
        return $response;
    }

    public function report()
    {
        $content = [];

        $content['message'] = [
            '#markup' => t('Bellow is a list of PAM Academy Subscriptions')
        ];

        // Constrói o formulário de filtro.
        $filter_form = \Drupal::formBuilder()->getForm(ReportFilterForm::class);
        $content['filter_form'] = $filter_form;

        // Captura os parâmetros de filtro da URL.
        $filters = \Drupal::request()->query->all();

        // Carrega os dados do relatório com os filtros aplicados.


        $headers = [
            t('Name'),
            t('Page'),
            t('Phone'),
            t('E-mail'),
            t('Company'),
            t('Segment'),
            t('Acting'),
            t('City'),
            t('State'),
            t('Country'),
            t('Download'),
            t('Type'),
            t('Date'),
        ];

         // Define o limite de resultados por página (exemplo: 10).
        $limit = isset($filters['limite']) && $filters['limite'] != '' ? $filters['limite'] : 10;

        $table_rows = $this->load($filters, $limit);
        $normalized_rows = [];
        foreach ($table_rows as $row) {
          $row['created'] = date('d/m/Y',$row['created']);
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

        $url = \Drupal\Core\Url::fromRoute('pam_download.excel_report', [], ['query' => $filters])->toString();

        $content['download_button'] = [
          '#markup' => '<a href="' . $url . '" class="button">Download Report</a>',
        ];

        $content['#cache']['max-age'] = 0;

        return $content;
    }
}

<?php

/**
 * @file
 * A form to collect subscriptions to pam academy
 */

namespace Drupal\pamacademyform\Controller;

  use Drupal\Core\Controller\ControllerBase;
  use Drupal\Core\Database\Database;
  use Drupal\pamacademyform\Form\ReportFilterForm;
  use Symfony\Component\HttpFoundation\Request;
  use Drupal\Core\Database\Query\PagerSelectExtender;
  use PhpOffice\PhpSpreadsheet\Spreadsheet;
  use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ReportController extends ControllerBase {

    protected function load(array $filters = [], $limit = 5)
    {
        try {

            $database = \Drupal::database();

            $select_query = $database->select('pamacademyform','p');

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

            // Aplica filtros na query.
            if (!empty($filters['username'])) {
              $select_query->condition('u.name', '%' . $database->escapeLike($filters['username']) . '%', 'LIKE');
            }
            if (!empty($filters['module'])) {
              $select_query->condition('n.title', '%' . $database->escapeLike($filters['module']) . '%', 'LIKE');
            }
            if (!empty($filters['email'])) {
              $select_query->condition('p.email', '%' . $database->escapeLike($filters['email']) . '%', 'LIKE');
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
        $sheet->setCellValue('B1', 'PAM Module');
        $sheet->setCellValue('C1', 'Phone');
        $sheet->setCellValue('D1', 'E-mail');
        $sheet->setCellValue('E1', 'Company');
        $sheet->setCellValue('F1', 'Segment');
        $sheet->setCellValue('G1', 'Acting');
        $sheet->setCellValue('H1', 'City');
        $sheet->setCellValue('I1', 'State');
        $sheet->setCellValue('J1', 'Country');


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
            $row++;
        }

        // Create a writer and save the file.
        $writer = new Xlsx($spreadsheet);

        // Set the filename.
        $filename = 'pam_academy_report.xlsx';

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
            t('PAM Module'),
            t('Phone'),
            t('E-mail'),
            t('Company'),
            t('Segment'),
            t('Acting'),
            t('City'),
            t('State'),
            t('Country'),
        ];

         // Define o limite de resultados por página (exemplo: 10).
        $limit = isset($filters['limite']) && $filters['limite'] != '' ? $filters['limite'] : 10;

        $table_rows = $this->load($filters, $limit);

        $content['table'] = [
            '#type' => 'table',
            '#header' => $headers,
            '#rows' => $table_rows,
            '#empty' => t('No entries available.'),
        ];

        // Adiciona o pager.
        $content['pager'] = [
          '#type' => 'pager',
        ];

        $url = \Drupal\Core\Url::fromRoute('pamacademyform.excel_report', [], ['query' => $filters])->toString();

        $content['download_button'] = [
          '#markup' => '<a href="' . $url . '" class="button">Download Report</a>',
        ];

        $content['#cache']['max-age'] = 0;

        return $content;
    }
}

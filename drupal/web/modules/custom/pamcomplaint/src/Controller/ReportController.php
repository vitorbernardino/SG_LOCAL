<?php

/**
 * @file
 * A form to collect subscriptions to pam academy
 */

 namespace Drupal\pamcomplaint\Controller;

  use Drupal\Core\Controller\ControllerBase;
  use Drupal\Core\Database\Database;
  use Drupal\Component\Render\FormattableMarkup;
  use Drupal\pamcomplaint\Form\ReportFilterForm;
  use Drupal\Core\Database\Query\PagerSelectExtender;
  use PhpOffice\PhpSpreadsheet\Spreadsheet;
  use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ReportController extends ControllerBase {

    protected function load(array $filters = [], $limit = 5)
    {
        try {

            $database = \Drupal::database();

            $select_query = $database->select('pamcomplaint','p');

            $select_query->leftJoin('users_field_data', 'u', 'p.uid = u.uid');

            $select_query->leftJoin('node_field_data', 'n', 'p.nid = n.nid');


            $select_query->addField('p', 'name');
            $select_query->addField('p', 'segment');
            $select_query->addField('p', 'email');
            $select_query->addField('p', 'office');
            $select_query->addField('p', 'type');
            $select_query->addField('p', 'location');
            $select_query->addField('p', 'description');
            $select_query->addField('p', 'protocol');
            $select_query->addField('p', 'document_path');

            // Aplica filtros na query.
            if (!empty($filters['start'])) {
              $start_date = strtotime($filters['start'] . ' 00:00:00');
              $select_query->condition('p.created', $start_date, '>=');
            }

            if (!empty($filters['end'])) {
              $start_date = strtotime($filters['end'] . ' 23:59:59');
              $select_query->condition('p.created', $start_date, '<=');
            }

            if (!empty($filters['type'])) {
              $select_query->condition('p.type', '%' . $database->escapeLike($filters['type']) . '%', 'LIKE');
            }
            if (!empty($filters['protocol'])) {
              $select_query->condition('p.protocol', '%' . $database->escapeLike($filters['protocol']) . '%', 'LIKE');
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
        $sheet->setCellValue('B1', 'Segment');
        $sheet->setCellValue('C1', 'E-mail');
        $sheet->setCellValue('D1', 'Office');
        $sheet->setCellValue('E1', 'Type');
        $sheet->setCellValue('F1', 'Location');
        $sheet->setCellValue('G1', 'Description');
        $sheet->setCellValue('H1', 'Protocol');
        $sheet->setCellValue('I1', 'Arquivo');

        // $select_query->addField('p', 'name');
        // $select_query->addField('p', 'segment');
        // $select_query->addField('p', 'email');
        // $select_query->addField('p', 'office');
        // $select_query->addField('p', 'type');
        // $select_query->addField('p', 'location');
        // $select_query->addField('p', 'description');
        // $select_query->addField('p', 'protocol');
        // $select_query->addField('p', 'document_path');


        // Fetch data for the report based on filters.

        $limit = isset($filters['limite']) && $filters['limite'] != '' ? $filters['limite'] : 10;

        $data = $this->load($filters, $limit); // Load data with applied filters.

        // Populate the sheet with data.
        $row = 2; // Start from the second row (after headers)
        foreach ($data as $entry) {
            $sheet->setCellValue('A' . $row, $entry['name']);
            $sheet->setCellValue('B' . $row, $entry['segment']);
            $sheet->setCellValue('C' . $row, $entry['email']);
            $sheet->setCellValue('D' . $row, $entry['office']);
            $sheet->setCellValue('E' . $row, $entry['type']);
            $sheet->setCellValue('F' . $row, $entry['location']);
            $sheet->setCellValue('G' . $row, $entry['description']);
            $sheet->setCellValue('H' . $row, $entry['protocol']);
            $sheet->setCellValue('I' . $row, $entry['document_path']);
            $row++;
        }

        // Create a writer and save the file.
        $writer = new Xlsx($spreadsheet);

        // Set the filename.
        $filename = 'pam_complaint_report.xlsx';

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
            '#markup' => t('Bellow is a list of PAM Complaint Subscriptions')
        ];

        // Constrói o formulário de filtro.
        $filter_form = \Drupal::formBuilder()->getForm(ReportFilterForm::class);
        $content['filter_form'] = $filter_form;

         // Captura os parâmetros de filtro da URL.
        $filters = \Drupal::request()->query->all();

        $headers = [
            t('Name'),
            t('Segmento'),
            t('E-mail'),
            t('Cargo'),
            t('Tipo'),
            t('Local'),
            t('Descrição'),
            t('Protocolo'),
            t('Anexo'),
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

        $url = \Drupal\Core\Url::fromRoute('pamcomplaint.excel_report', [], ['query' => $filters])->toString();

        $content['download_button'] = [
          '#markup' => '<a href="' . $url . '" class="button">Download Report</a>',
        ];


        $content['#cache']['max-age'] = 0;

        return $content;
    }
}

<?php

/**
 * @file
 * A form to collect subscriptions to pam academy
 */

 namespace Drupal\sacforms\Controller;

  use Drupal\Core\Controller\ControllerBase;
  use Drupal\Core\Database\Database;
  use Drupal\Component\Render\FormattableMarkup;
  use Drupal\sacforms\Form\OtherReportFilterForm;
  use Symfony\Component\HttpFoundation\Request;
  use Drupal\Core\Database\Query\PagerSelectExtender;

  use PhpOffice\PhpSpreadsheet\Spreadsheet;
  use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class DoubtsReportController extends ControllerBase {

    protected function load(array $filters = [], $limit = 5)
    {
        try {

            $database = \Drupal::database();

            $select_query = $database->select('doubtsform','p');

            $select_query->leftJoin('users_field_data', 'u', 'p.uid = u.uid');

            $select_query->leftJoin('node_field_data', 'n', 'p.nid = n.nid');


            $select_query->addField('p', 'name');
            $select_query->addField('p', 'company_name');
            $select_query->addField('p', 'phone');
            $select_query->addField('p', 'email');
            $select_query->addField('p', 'market');
            $select_query->addField('p', 'segment');
            $select_query->addField('p', 'acting');
            $select_query->addField('p', 'type');
            $select_query->addField('p', 'subject');
            $select_query->addField('p', 'message');

            // Aplica filtros na query.
            if (!empty($filters['start'])) {
              $start_date = strtotime($filters['start'] . ' 00:00:00');
              $select_query->condition('p.created', $start_date, '>=');
            }

            if (!empty($filters['end'])) {
              $start_date = strtotime($filters['end'] . ' 23:59:59');
              $select_query->condition('p.created', $start_date, '<=');
            }

            if (!empty($filters['company_name'])) {
              $select_query->condition('p.company_name', '%' . $database->escapeLike($filters['company_name']) . '%', 'LIKE');
            }

            if (!empty($filters['market'])) {
              $select_query->condition('p.market', '%' . $database->escapeLike($filters['market']) . '%', 'LIKE');
            }

            if (!empty($filters['segment'])) {
              $select_query->condition('p.segment', '%' . $database->escapeLike($filters['segment']) . '%', 'LIKE');
            }

            if (!empty($filters['type'])) {
              $select_query->condition('p.type', '%' . $database->escapeLike($filters['type']) . '%', 'LIKE');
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
        $sheet->setCellValue('B1', 'Company');
        $sheet->setCellValue('C1', 'Phone');
        $sheet->setCellValue('D1', 'E-mail');
        $sheet->setCellValue('E1', 'Market');
        $sheet->setCellValue('F1', 'Segment');
        $sheet->setCellValue('G1', 'Acting');
        $sheet->setCellValue('H1', 'Type');
        $sheet->setCellValue('I1', 'Subject');
        $sheet->setCellValue('J1', 'Message');


        // Fetch data for the report based on filters.

        $limit = isset($filters['limite']) && $filters['limite'] != '' ? $filters['limite'] : 10;

        $data = $this->load($filters, $limit); // Load data with applied filters.

        // Populate the sheet with data.
        $row = 2; // Start from the second row (after headers)
        foreach ($data as $entry) {
            $sheet->setCellValue('A' . $row, $entry['name']);
            $sheet->setCellValue('B' . $row, $entry['company_name']);
            $sheet->setCellValue('C' . $row, $entry['phone']);
            $sheet->setCellValue('D' . $row, $entry['email']);
            $sheet->setCellValue('E' . $row, $entry['market']);
            $sheet->setCellValue('F' . $row, $entry['segment']);
            $sheet->setCellValue('G' . $row, $entry['acting']);
            $sheet->setCellValue('H' . $row, $entry['type'] == 1 ? 'Dúvida técnica':'Outras dúvidas');
            $sheet->setCellValue('I' . $row, $entry['subject']);
            $sheet->setCellValue('J' . $row, $entry['message']);
            $row++;
        }

        // Create a writer and save the file.
        $writer = new Xlsx($spreadsheet);

        // Set the filename.
        $filename = 'pam_doubts_report.xlsx';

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
          '#markup' => t('Bellow is a list of PAM Contact "Others" Form Subscriptions')
        ];

         // Constrói o formulário de filtro.
        $filter_form = \Drupal::formBuilder()->getForm(OtherReportFilterForm::class);
        $content['filter_form'] = $filter_form;

        // Captura os parâmetros de filtro da URL.
        $filters = \Drupal::request()->query->all();

        // Carrega os dados do relatório com os filtros aplicados.

        $headers = [
            t('Nome completo'),
            t('Nome da empresa'),
            t('Telefone'),
            t('E-mail'),
            t('Mercado'),
            t('Segmento de atuação'),
            t('Area de atuação'),
            t('Tipo de Dúvida'),
            t('Assunto'),
            t('Mensagem'),
        ];

        // Define o limite de resultados por página (exemplo: 10).
        $limit = isset($filters['limite']) && $filters['limite'] != '' ? $filters['limite'] : 10;

        $table_rows = $this->load($filters, $limit);

        $normalized_rows = [];
        foreach ($table_rows as $row) {
          $row['type'] =  $row['type'] ? 'Dúvida técnica' : 'Outras dúvidas';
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

        $url = \Drupal\Core\Url::fromRoute('sacformsdoubts.excel_report', [], ['query' => $filters])->toString();

        $content['download_button'] = [
          '#markup' => '<a href="' . $url . '" class="button">Download Report</a>',
        ];

        $content['#cache']['max-age'] = 0;

        return $content;
    }
}

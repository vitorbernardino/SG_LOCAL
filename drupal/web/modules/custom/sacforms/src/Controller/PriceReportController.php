<?php

/**
 * @file
 * A form to collect subscriptions to pam academy
 */

 namespace Drupal\sacforms\Controller;

  use Drupal\Core\Controller\ControllerBase;
  use Drupal\Core\Database\Database;
  use Drupal\Component\Render\FormattableMarkup;
  use Drupal\sacforms\Form\PriceReportFilterForm;
  use Symfony\Component\HttpFoundation\Request;
  use Drupal\Core\Database\Query\PagerSelectExtender;

  use PhpOffice\PhpSpreadsheet\Spreadsheet;
  use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class PriceReportController extends ControllerBase {

    protected function load(array $filters = [], $limit = 5)
    {
        try {

            $database = \Drupal::database();

            $select_query = $database->select('pamquoteform','p');

            $select_query->leftJoin('users_field_data', 'u', 'p.uid = u.uid');

            $select_query->leftJoin('node_field_data', 'n', 'p.nid = n.nid');


            $select_query->addField('p', 'name');
            $select_query->addField('p', 'company_name');
            $select_query->addField('p', 'phone');
            $select_query->addField('p', 'email');
            $select_query->addField('p', 'market');
            $select_query->addField('p', 'segment');
            $select_query->addField('p', 'type');
            $select_query->addField('p', 'project_name');
            $select_query->addField('p', 'start_forecast');
            $select_query->addField('p', 'cep');
            $select_query->addField('p', 'country');
            $select_query->addField('p', 'state');
            $select_query->addField('p', 'message');
            $select_query->addField('p', 'document');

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

            if (!empty($filters['cnpj'])) {
              $select_query->condition('p.cnpj', '%' . $database->escapeLike($filters['cnpj']) . '%', 'LIKE');
            }

            if (!empty($filters['interest'])) {
              $select_query->condition('p.interest', '%' . $database->escapeLike($filters['interest']) . '%', 'LIKE');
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
        $sheet->setCellValue('G1', 'Doubt');
        $sheet->setCellValue('H1', 'Project');
        $sheet->setCellValue('I1', 'Start');
        $sheet->setCellValue('J1', 'CEP');
        $sheet->setCellValue('K1', 'Country');
        $sheet->setCellValue('L1', 'State');
        $sheet->setCellValue('M1', 'Message');
        $sheet->setCellValue('N1', 'File');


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
            $sheet->setCellValue('G' . $row, $entry['type']);
            $sheet->setCellValue('H' . $row, $entry['project_name']);
            $sheet->setCellValue('I' . $row, $entry['start_forecast']);
            $sheet->setCellValue('J' . $row, $entry['cep']);
            $sheet->setCellValue('K' . $row, $entry['country']);
            $sheet->setCellValue('L' . $row, $entry['state']);
            $sheet->setCellValue('M' . $row, $entry['message']);
            $sheet->setCellValue('N' . $row, $entry['document']);
            $row++;
        }

        // Create a writer and save the file.
        $writer = new Xlsx($spreadsheet);

        // Set the filename.
        $filename = 'pam_quote_report.xlsx';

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
          '#markup' => t('Bellow is a list of PAM Contact "Quotes" Form Subscriptions')
        ];

         // Constrói o formulário de filtro.
        $filter_form = \Drupal::formBuilder()->getForm(PriceReportFilterForm::class);
        $content['filter_form'] = $filter_form;

        // Captura os parâmetros de filtro da URL.
        $filters = \Drupal::request()->query->all();

        $headers = [
            t('Nome completo'),
            t('Nome da empresa'),
            t('Telefone'),
            t('E-mail'),
            t('Mercado'),
            t('Segmento de atuação'),
            t('Tipo de Dúvida'),
            t('Nome do Projeto'),
            t('Previsão Início'),
            t('CEP'),
            t('País'),
            t('Estado'),
            t('Mensagem'),
            t('Anexo'),
        ];

        // Define o limite de resultados por página (exemplo: 10).
        $limit = isset($filters['limite']) && $filters['limite'] != '' ? $filters['limite'] : 10;

        $table_rows = $this->load($filters, $limit);

        $normalized_rows = [];
        foreach ($table_rows as $row) {

          $row['start_forecast'] =  date('d/m/Y', strtotime($row['start_forecast']));
          $row['type'] =  $row['type'] ? 'Solicitação de cotação' : 'Consulta de cotação enviada';
          $href = trim((string) ($row['document'] ?? ''));
          $row['document'] = $href !== ''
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

        $url = \Drupal\Core\Url::fromRoute('sacformsquote.excel_report', [], ['query' => $filters])->toString();

        $content['download_button'] = [
          '#markup' => '<a href="' . $url . '" class="button">Download Report</a>',
        ];

        $content['#cache']['max-age'] = 0;

        return $content;
    }
}

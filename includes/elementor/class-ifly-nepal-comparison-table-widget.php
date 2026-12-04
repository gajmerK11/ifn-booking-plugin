<?php
/**
 * Comparison Table widget.
 *
 * Columns are defined once (a heading and an alignment each); every row is a
 * few lines of text, one line per cell, in column order. The output is a real
 * table: a caption, header cells with scope, and the first cell of each row as
 * its row header, so it reads well to people, search engines and screen
 * readers. Cells keep links, bold, italic and line breaks.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Elementor widget: comparison table.
 */
class IFly_Nepal_Comparison_Table_Widget extends \Elementor\Widget_Base {

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'iflynepal-comparison-table';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Comparison Table', 'iflynepal' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-table';
	}

	/**
	 * Panel group.
	 *
	 * @return string[]
	 */
	public function get_categories() {
		return array( IFLYNEPAL_BOOKING_TYPE_ROWS_CATEGORY );
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'iflynepal', 'table', 'compare', 'comparison', 'prices', 'costs', 'grid' );
	}

	/**
	 * Stylesheet printed only on pages that hold this widget.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array( IFLYNEPAL_BOOKING_COMPARISON_TABLE_STYLE );
	}

	/**
	 * Keeps Elementor's wrapper markup minimal.
	 *
	 * @return bool
	 */
	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	/**
	 * Heading tags an editor may choose.
	 *
	 * @return array<string,string>
	 */
	private function heading_tags() {
		return array(
			'h1' => 'H1',
			'h2' => 'H2',
			'h3' => 'H3',
			'h4' => 'H4',
			'h5' => 'H5',
			'h6' => 'H6',
		);
	}

	/**
	 * Where the intro line sits relative to the heading.
	 *
	 * @return array<string,string>
	 */
	private function intro_positions() {
		return array(
			'below'        => __( 'Below the heading', 'iflynepal' ),
			'above'        => __( 'Above the heading', 'iflynepal' ),
			'right-bottom' => __( 'Right of the heading, bottom aligned', 'iflynepal' ),
			'right-center' => __( 'Right of the heading, centred', 'iflynepal' ),
			'right-top'    => __( 'Right of the heading, top aligned', 'iflynepal' ),
		);
	}

	/**
	 * Cell alignments.
	 *
	 * @return array<string,string>
	 */
	private function aligns() {
		return array(
			'left'   => __( 'Left', 'iflynepal' ),
			'center' => __( 'Centre', 'iflynepal' ),
			'right'  => __( 'Right', 'iflynepal' ),
		);
	}

	/**
	 * Controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$controls = \Elementor\Controls_Manager::class;

		/* ------------------------------------------------------------ Heading. */
		$this->start_controls_section( 'section_heading', array( 'label' => __( 'Heading', 'iflynepal' ) ) );

		$this->add_control(
			'heading',
			array(
				'label'       => __( 'Heading', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'label_block' => true,
				'placeholder' => __( 'Retreat Styles Compared', 'iflynepal' ),
				'description' => __( 'Left empty, no heading is printed.', 'iflynepal' ),
			)
		);

		$this->add_control(
			'heading_tag',
			array(
				'label'   => __( 'Heading tag', 'iflynepal' ),
				'type'    => $controls::SELECT,
				'options' => $this->heading_tags(),
				'default' => 'h2',
			)
		);

		$this->add_control(
			'intro',
			array(
				'label'       => __( 'Intro line', 'iflynepal' ),
				'type'        => $controls::TEXTAREA,
				'rows'        => 3,
				'description' => __( 'Left empty, nothing is printed.', 'iflynepal' ),
			)
		);

		$this->add_control(
			'intro_position',
			array(
				'label'   => __( 'Intro position', 'iflynepal' ),
				'type'    => $controls::SELECT,
				'options' => $this->intro_positions(),
				'default' => 'below',
			)
		);

		$this->end_controls_section();

		/* ------------------------------------------------------------ Columns. */
		$this->start_controls_section( 'section_columns', array( 'label' => __( 'Columns', 'iflynepal' ) ) );

		$columns = new \Elementor\Repeater();

		$columns->add_control(
			'label',
			array(
				'label'       => __( 'Column heading', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'label_block' => true,
			)
		);

		$columns->add_control(
			'align',
			array(
				'label'   => __( 'Text alignment', 'iflynepal' ),
				'type'    => $controls::SELECT,
				'options' => $this->aligns(),
				'default' => 'left',
			)
		);

		$this->add_control(
			'columns',
			array(
				'label'         => __( 'Columns', 'iflynepal' ),
				'type'          => $controls::REPEATER,
				'fields'        => $columns->get_controls(),
				'default'       => array(
					array( 'label' => __( 'Name', 'iflynepal' ) ),
					array( 'label' => __( 'Length', 'iflynepal' ) ),
					array( 'label' => __( 'From', 'iflynepal' ) ),
				),
				'title_field'   => '{{ label || "Column" }}',
				'prevent_empty' => false,
			)
		);

		$this->end_controls_section();

		/* ---------------------------------------------------------------- Rows. */
		$this->start_controls_section( 'section_rows', array( 'label' => __( 'Rows', 'iflynepal' ) ) );

		$rows = new \Elementor\Repeater();

		$rows->add_control(
			'cells',
			array(
				'label'       => __( 'Cells, one per line', 'iflynepal' ),
				'type'        => $controls::TEXTAREA,
				'rows'        => 6,
				'description' => __( 'One line for each column, in the same order as the Columns list. Links, bold, italic and line breaks are kept.', 'iflynepal' ),
			)
		);

		$rows->add_control(
			'dot',
			array(
				'label'       => __( 'Colour dot (optional)', 'iflynepal' ),
				'type'        => $controls::COLOR,
				'description' => __( 'A small dot of this colour before the first cell.', 'iflynepal' ),
			)
		);

		$this->add_control(
			'rows',
			array(
				'label'         => __( 'Rows', 'iflynepal' ),
				'type'          => $controls::REPEATER,
				'fields'        => $rows->get_controls(),
				'title_field'   => '{{ ( cells || "" ).split( "\n" )[ 0 ] || "Row" }}',
				'prevent_empty' => false,
			)
		);

		$this->add_control(
			'row_header',
			array(
				'label'        => __( 'First cell is the row heading', 'iflynepal' ),
				'type'         => $controls::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => __( 'Marks the first cell of each row as its heading, which helps screen readers and search engines. It is shown in bold.', 'iflynepal' ),
				'separator'    => 'before',
			)
		);

		$this->add_control(
			'striped',
			array(
				'label'        => __( 'Alternate row shading', 'iflynepal' ),
				'type'         => $controls::SWITCHER,
				'return_value' => 'yes',
			)
		);

		$this->add_control(
			'note',
			array(
				'label'       => __( 'Note under the table (optional)', 'iflynepal' ),
				'type'        => $controls::TEXTAREA,
				'rows'        => 3,
				'separator'   => 'before',
				'description' => __( 'For example: "Prices are per person. Flights are not included." Links, bold and italic are kept.', 'iflynepal' ),
			)
		);

		$this->add_control(
			'caption',
			array(
				'label'       => __( 'Table summary for screen readers (optional)', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'label_block' => true,
				'description' => __( 'Not shown on the page. Left empty, the heading is used.', 'iflynepal' ),
			)
		);

		$this->end_controls_section();

		$this->register_style_controls();
	}

	/**
	 * Style tab.
	 *
	 * @return void
	 */
	private function register_style_controls() {
		$controls = \Elementor\Controls_Manager::class;
		$typo     = \Elementor\Group_Control_Typography::get_type();

		$pairs = array(
			'heading' => array( __( 'Heading', 'iflynepal' ), '.ifn-table__heading' ),
			'intro'   => array( __( 'Intro', 'iflynepal' ), '.ifn-table__intro' ),
			'th'      => array( __( 'Column headings', 'iflynepal' ), '.ifn-table__table thead th' ),
			'cell'    => array( __( 'Cells', 'iflynepal' ), '.ifn-table__table tbody td, {{WRAPPER}} .ifn-table__table tbody th' ),
			'note'    => array( __( 'Note', 'iflynepal' ), '.ifn-table__note' ),
		);

		foreach ( $pairs as $key => $pair ) {
			$this->start_controls_section(
				'style_' . $key,
				array(
					'label' => $pair[0],
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				)
			);

			$this->add_group_control(
				$typo,
				array(
					'name'     => $key . '_typography',
					'selector' => '{{WRAPPER}} ' . $pair[1],
				)
			);

			$this->add_control(
				$key . '_color',
				array(
					'label'     => __( 'Colour', 'iflynepal' ),
					'type'      => $controls::COLOR,
					'selectors' => array( '{{WRAPPER}} ' . $pair[1] => 'color: {{VALUE}};' ),
				)
			);

			if ( 'th' === $key ) {
				$this->add_control(
					'th_background',
					array(
						'label'     => __( 'Background', 'iflynepal' ),
						'type'      => $controls::COLOR,
						'selectors' => array( '{{WRAPPER}} .ifn-table__table thead th' => 'background-color: {{VALUE}};' ),
					)
				);
			}

			$this->end_controls_section();
		}

		$this->start_controls_section(
			'style_table',
			array(
				'label' => __( 'Table', 'iflynepal' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'cell_padding',
			array(
				'label'      => __( 'Cell padding', 'iflynepal' ),
				'type'       => $controls::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .ifn-table__table th, {{WRAPPER}} .ifn-table__table td' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'line_color',
			array(
				'label'     => __( 'Line colour', 'iflynepal' ),
				'type'      => $controls::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifn-table__table th, {{WRAPPER}} .ifn-table__table td' => 'border-color: {{VALUE}};',
					'{{WRAPPER}} .ifn-table__scroll' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'stripe_color',
			array(
				'label'     => __( 'Shading colour', 'iflynepal' ),
				'type'      => $controls::COLOR,
				'selectors' => array( '{{WRAPPER}} .ifn-table--striped .ifn-table__table tbody tr:nth-child(even)' => 'background-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'table_radius',
			array(
				'label'      => __( 'Corner radius', 'iflynepal' ),
				'type'       => $controls::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 30,
					),
				),
				'selectors'  => array( '{{WRAPPER}} .ifn-table__scroll' => 'border-radius: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Cell markup: plain text with links, bold, italic and breaks.
	 *
	 * @param string $text Typed text.
	 * @return string Safe HTML.
	 */
	private function cell_html( $text ) {
		return wp_kses(
			nl2br( $text ),
			array(
				'a'      => array(
					'href'   => true,
					'title'  => true,
					'rel'    => true,
					'target' => true,
				),
				'strong' => array(),
				'em'     => array(),
				'br'     => array(),
			)
		);
	}

	/**
	 * Prints the table.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$editing  = \Elementor\Plugin::$instance->editor->is_edit_mode();

		$columns = array();

		foreach ( isset( $settings['columns'] ) && is_array( $settings['columns'] ) ? $settings['columns'] : array() as $column ) {
			$align = isset( $column['align'], $this->aligns()[ $column['align'] ] ) ? $column['align'] : 'left';

			$columns[] = array(
				'label' => isset( $column['label'] ) ? trim( (string) $column['label'] ) : '',
				'align' => $align,
			);
		}

		$rows = array();

		foreach ( isset( $settings['rows'] ) && is_array( $settings['rows'] ) ? $settings['rows'] : array() as $row ) {
			$lines = array_map( 'trim', (array) preg_split( '/\R/', isset( $row['cells'] ) ? (string) $row['cells'] : '' ) );

			if ( '' === implode( '', $lines ) ) {
				continue;
			}

			$rows[] = array(
				'cells' => $lines,
				'dot'   => isset( $row['dot'] ) ? iflynepal_booking_comparison_table_safe_color( $row['dot'] ) : '',
			);
		}

		if ( ! $columns || ! $rows ) {
			if ( $editing ) {
				echo '<div class="ifn-table"><p class="ifn-table__note">' . esc_html__( 'Comparison Table: add the columns, then add a row and type one cell per line.', 'iflynepal' ) . '</p></div>';
			}

			return;
		}

		$heading_tag = isset( $settings['heading_tag'], $this->heading_tags()[ $settings['heading_tag'] ] ) ? $settings['heading_tag'] : 'h2';
		$position    = isset( $settings['intro_position'], $this->intro_positions()[ $settings['intro_position'] ] ) ? $settings['intro_position'] : 'below';
		$heading     = trim( (string) $settings['heading'] );
		$intro       = trim( (string) $settings['intro'] );
		$note        = trim( (string) $settings['note'] );
		$summary     = trim( (string) $settings['caption'] );
		$summary     = '' !== $summary ? $summary : ( '' !== $heading ? $heading : __( 'Comparison table', 'iflynepal' ) );
		$row_header  = ! isset( $settings['row_header'] ) || 'yes' === $settings['row_header'];
		$striped     = isset( $settings['striped'] ) && 'yes' === $settings['striped'];

		printf( '<div class="ifn-table%s">', $striped ? ' ifn-table--striped' : '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed class names.

		if ( '' !== $heading || '' !== $intro ) {
			printf( '<div class="ifn-table__head ifn-table__head--%s">', esc_attr( $position ) );

			if ( '' !== $heading ) {
				printf( '<%1$s class="ifn-table__heading">%2$s</%1$s>', esc_attr( $heading_tag ), esc_html( $heading ) );
			}

			if ( '' !== $intro ) {
				echo '<p class="ifn-table__intro">' . esc_html( $intro ) . '</p>';
			}

			echo '</div>';
		}

		// The box scrolls sideways on narrow screens, and can be reached with the keyboard.
		printf( '<div class="ifn-table__scroll" role="region" aria-label="%s" tabindex="0">', esc_attr( $summary ) );
		echo '<table class="ifn-table__table">';
		echo '<caption class="ifn-table__sr">' . esc_html( $summary ) . '</caption>';
		echo '<thead><tr>';

		foreach ( $columns as $column ) {
			printf( '<th scope="col" class="ifn-table__cell--%1$s">%2$s</th>', esc_attr( $column['align'] ), esc_html( $column['label'] ) );
		}

		echo '</tr></thead><tbody>';

		foreach ( $rows as $row ) {
			echo '<tr>';

			foreach ( $columns as $index => $column ) {
				$text    = isset( $row['cells'][ $index ] ) ? $row['cells'][ $index ] : '';
				$is_head = ( 0 === $index && $row_header );
				$tag     = $is_head ? 'th scope="row"' : 'td';
				$close   = $is_head ? 'th' : 'td';
				$dot     = ( 0 === $index && '' !== $row['dot'] ) ? '<span class="ifn-table__dot" style="background:' . esc_attr( $row['dot'] ) . '" aria-hidden="true"></span>' : '';

				printf(
					'<%1$s class="ifn-table__cell--%2$s">%3$s%4$s</%5$s>', // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- tag names are fixed; the dot and the text are escaped or filtered below.
					$tag, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					esc_attr( $column['align'] ),
					$dot, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- colour validated and escaped above.
					$this->cell_html( $text ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- passed through wp_kses.
					$close // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				);
			}

			echo '</tr>';
		}

		echo '</tbody></table></div>';

		if ( '' !== $note ) {
			echo '<p class="ifn-table__note">' . $this->cell_html( $note ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- passed through wp_kses.
		}

		echo '</div>';
	}
}

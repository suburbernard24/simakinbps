{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
{!! '<?mso-application progid="Excel.Sheet"?>' !!}
<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:o="urn:schemas-microsoft-com:office:office"
 xmlns:x="urn:schemas-microsoft-com:office:excel"
 xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">
 <Styles>
  <Style ss:ID="Default" ss:Name="Normal"><Font ss:FontName="Arial" ss:Size="10"/></Style>
  <Style ss:ID="Bold"><Font ss:FontName="Arial" ss:Size="10" ss:Bold="1"/></Style>
  <Style ss:ID="Title"><Alignment ss:Horizontal="Center"/><Font ss:FontName="Arial" ss:Size="12" ss:Bold="1"/></Style>
  <Style ss:ID="Tag"><Alignment ss:Horizontal="Right"/><Font ss:FontName="Arial" ss:Size="11" ss:Bold="1"/></Style>
  <Style ss:ID="Th"><Alignment ss:Horizontal="Center" ss:Vertical="Center" ss:WrapText="1"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/></Borders><Font ss:FontName="Arial" ss:Size="10" ss:Bold="1"/><Interior ss:Color="#E2E8F0" ss:Pattern="Solid"/></Style>
  <Style ss:ID="Td"><Alignment ss:Vertical="Center" ss:WrapText="1"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/></Borders></Style>
  <Style ss:ID="TdC"><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/></Borders></Style>
  <Style ss:ID="Group"><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/></Borders><Font ss:FontName="Arial" ss:Size="10" ss:Bold="1"/><Interior ss:Color="#F1F5F9" ss:Pattern="Solid"/></Style>
 </Styles>

 @php
  $utama = collect($kinerja['utama'] ?? []);
  $tambahan = collect($kinerja['tambahan'] ?? []);
  $avgKuantitas = number_format((float) ($kinerja['avg_kuantitas'] ?? 0), 2);
  $avgKualitas = number_format((float) ($kinerja['avg_kualitas'] ?? 0), 2);
  $nilaiCkp = number_format((float) ($kinerja['nilai_ckp'] ?? 0), 2);
 @endphp

 <Worksheet ss:Name="CKP-T">
  <Table>
   <Column ss:Width="35"/><Column ss:Width="260"/><Column ss:Width="80"/><Column ss:Width="80"/><Column ss:Width="110"/>
   <Row><Cell ss:Index="5" ss:StyleID="Tag"><Data ss:Type="String">CKP-T</Data></Cell></Row>
   <Row><Cell ss:MergeAcross="4" ss:StyleID="Title"><Data ss:Type="String">Target Kinerja Pegawai Tahun {{ $tahun }}</Data></Cell></Row>
   <Row/>
   <Row><Cell ss:Index="2"><Data ss:Type="String">Satuan Organisasi</Data></Cell><Cell><Data ss:Type="String">: BPS Kabupaten Manggarai</Data></Cell></Row>
   <Row><Cell ss:Index="2"><Data ss:Type="String">Nama</Data></Cell><Cell><Data ss:Type="String">: {{ $pegawai->name }}</Data></Cell></Row>
   <Row><Cell ss:Index="2"><Data ss:Type="String">Jabatan</Data></Cell><Cell><Data ss:Type="String">: {{ $pegawai->jabatan ?? '-' }}</Data></Cell></Row>
   <Row><Cell ss:Index="2"><Data ss:Type="String">Periode</Data></Cell><Cell><Data ss:Type="String">: {{ $namaBulan }} {{ $tahun }}</Data></Cell></Row>
   <Row/>
   <Row>
    <Cell ss:StyleID="Th"><Data ss:Type="String">No.</Data></Cell>
    <Cell ss:StyleID="Th"><Data ss:Type="String">Uraian Kegiatan</Data></Cell>
    <Cell ss:StyleID="Th"><Data ss:Type="String">Satuan</Data></Cell>
    <Cell ss:StyleID="Th"><Data ss:Type="String">Target Kuantitas</Data></Cell>
    <Cell ss:StyleID="Th"><Data ss:Type="String">Keterangan</Data></Cell>
   </Row>
   <Row><Cell ss:StyleID="Group"/><Cell ss:MergeAcross="3" ss:StyleID="Group"><Data ss:Type="String">UTAMA</Data></Cell></Row>
   @foreach($utama as $i => $item)
   <Row>
    <Cell ss:StyleID="TdC"><Data ss:Type="Number">{{ $i + 1 }}</Data></Cell>
    <Cell ss:StyleID="Td"><Data ss:Type="String">{{ $item->nama_kegiatan }}</Data></Cell>
    <Cell ss:StyleID="TdC"><Data ss:Type="String">{{ $item->satuan }}</Data></Cell>
    <Cell ss:StyleID="TdC"><Data ss:Type="Number">{{ $item->target_kuantitas }}</Data></Cell>
    <Cell ss:StyleID="Td"><Data ss:Type="String">{{ $item->keterangan ?? '' }}</Data></Cell>
   </Row>
   @endforeach
   <Row><Cell ss:StyleID="Group"/><Cell ss:MergeAcross="3" ss:StyleID="Group"><Data ss:Type="String">TAMBAHAN</Data></Cell></Row>
   @foreach($tambahan as $i => $item)
   <Row>
    <Cell ss:StyleID="TdC"><Data ss:Type="Number">{{ $i + 1 }}</Data></Cell>
    <Cell ss:StyleID="Td"><Data ss:Type="String">{{ $item->nama_kegiatan }}</Data></Cell>
    <Cell ss:StyleID="TdC"><Data ss:Type="String">{{ $item->satuan }}</Data></Cell>
    <Cell ss:StyleID="TdC"><Data ss:Type="Number">{{ $item->target_kuantitas }}</Data></Cell>
    <Cell ss:StyleID="Td"><Data ss:Type="String">{{ $item->keterangan ?? '' }}</Data></Cell>
   </Row>
   @endforeach
   <Row><Cell ss:MergeAcross="4" ss:StyleID="Group"><Data ss:Type="String">JUMLAH</Data></Cell></Row>
   <Row/><Row/>
   <Row><Cell ss:Index="2"><Data ss:Type="String">Pegawai yang Dinilai</Data></Cell><Cell ss:Index="4"><Data ss:Type="String">Pejabat Penilai</Data></Cell></Row>
   @if(!empty($verificationUrl))
   <Row><Cell ss:Index="4"><Data ss:Type="String">[QR VERIFIKASI DIGITAL: {{ $verificationUrl }}]</Data></Cell></Row>
   @else
   <Row/>
   @endif
   <Row/><Row/>
   <Row><Cell ss:Index="2" ss:StyleID="Bold"><Data ss:Type="String">{{ $pegawai->name }}</Data></Cell><Cell ss:Index="4" ss:StyleID="Bold"><Data ss:Type="String">{{ $kepala->name ?? '-' }}</Data></Cell></Row>
   <Row><Cell ss:Index="2"><Data ss:Type="String">NIP: {{ $pegawai->nip ?? '-' }}</Data></Cell><Cell ss:Index="4"><Data ss:Type="String">NIP: {{ $kepala->nip ?? '-' }}</Data></Cell></Row>
  </Table>
 </Worksheet>

 <Worksheet ss:Name="CKP-R">
  <Table>
   <Column ss:Width="35"/><Column ss:Width="240"/><Column ss:Width="90"/><Column ss:Width="70"/><Column ss:Width="65"/><Column ss:Width="65"/><Column ss:Width="70"/><Column ss:Width="75"/><Column ss:Width="100"/>
   <Row><Cell ss:Index="9" ss:StyleID="Tag"><Data ss:Type="String">CKP-R</Data></Cell></Row>
   <Row><Cell ss:MergeAcross="8" ss:StyleID="Title"><Data ss:Type="String">Capaian Kinerja Pegawai (CKP) Tahun {{ $tahun }}</Data></Cell></Row>
   <Row/>
   <Row><Cell ss:Index="2"><Data ss:Type="String">Satuan Organisasi</Data></Cell><Cell><Data ss:Type="String">: BPS Kabupaten Manggarai</Data></Cell></Row>
   <Row><Cell ss:Index="2"><Data ss:Type="String">Nama</Data></Cell><Cell><Data ss:Type="String">: {{ $pegawai->name }}</Data></Cell></Row>
   <Row><Cell ss:Index="2"><Data ss:Type="String">Jabatan</Data></Cell><Cell><Data ss:Type="String">: {{ $pegawai->jabatan ?? '-' }}</Data></Cell></Row>
   <Row><Cell ss:Index="2"><Data ss:Type="String">Periode</Data></Cell><Cell><Data ss:Type="String">: {{ $namaBulan }} {{ $tahun }}</Data></Cell></Row>
   <Row/>
   <Row>
    <Cell ss:StyleID="Th"><Data ss:Type="String">No.</Data></Cell>
    <Cell ss:StyleID="Th"><Data ss:Type="String">Uraian Kegiatan</Data></Cell>
    <Cell ss:StyleID="Th"><Data ss:Type="String">Asal Penugasan</Data></Cell>
    <Cell ss:StyleID="Th"><Data ss:Type="String">Satuan</Data></Cell>
    <Cell ss:StyleID="Th"><Data ss:Type="String">Target</Data></Cell>
    <Cell ss:StyleID="Th"><Data ss:Type="String">Realisasi</Data></Cell>
    <Cell ss:StyleID="Th"><Data ss:Type="String">Persentase</Data></Cell>
    <Cell ss:StyleID="Th"><Data ss:Type="String">Tingkat Kualitas</Data></Cell>
    <Cell ss:StyleID="Th"><Data ss:Type="String">Keterangan</Data></Cell>
   </Row>
   <Row><Cell ss:StyleID="Group"/><Cell ss:MergeAcross="7" ss:StyleID="Group"><Data ss:Type="String">UTAMA</Data></Cell></Row>
   @foreach($utama as $i => $item)
   <Row>
    <Cell ss:StyleID="TdC"><Data ss:Type="Number">{{ $i + 1 }}</Data></Cell>
    <Cell ss:StyleID="Td"><Data ss:Type="String">{{ $item->nama_kegiatan }}</Data></Cell>
    <Cell ss:StyleID="TdC"><Data ss:Type="String">{{ $item->asal_tim ?? ($item->tim->nama_tim ?? '-') }}</Data></Cell>
    <Cell ss:StyleID="TdC"><Data ss:Type="String">{{ $item->satuan }}</Data></Cell>
    <Cell ss:StyleID="TdC"><Data ss:Type="Number">{{ $item->target_kuantitas }}</Data></Cell>
    <Cell ss:StyleID="TdC"><Data ss:Type="Number">{{ $item->realisasi_kuantitas }}</Data></Cell>
    <Cell ss:StyleID="TdC"><Data ss:Type="Number">{{ number_format((float) ($item->persentase_kuantitas ?? 0), 2) }}</Data></Cell>
    <Cell ss:StyleID="TdC"><Data ss:Type="String">{{ $item->kualitas !== null ? number_format((float) $item->kualitas, 2) : '-' }}</Data></Cell>
    <Cell ss:StyleID="Td"><Data ss:Type="String">{{ $item->keterangan ?? '' }}</Data></Cell>
   </Row>
   @endforeach
   <Row><Cell ss:StyleID="Group"/><Cell ss:MergeAcross="7" ss:StyleID="Group"><Data ss:Type="String">TAMBAHAN</Data></Cell></Row>
   @foreach($tambahan as $i => $item)
   <Row>
    <Cell ss:StyleID="TdC"><Data ss:Type="Number">{{ $i + 1 }}</Data></Cell>
    <Cell ss:StyleID="Td"><Data ss:Type="String">{{ $item->nama_kegiatan }}</Data></Cell>
    <Cell ss:StyleID="TdC"><Data ss:Type="String">{{ $item->asal_tim ?? ($item->tim->nama_tim ?? '-') }}</Data></Cell>
    <Cell ss:StyleID="TdC"><Data ss:Type="String">{{ $item->satuan }}</Data></Cell>
    <Cell ss:StyleID="TdC"><Data ss:Type="Number">{{ $item->target_kuantitas }}</Data></Cell>
    <Cell ss:StyleID="TdC"><Data ss:Type="Number">{{ $item->realisasi_kuantitas }}</Data></Cell>
    <Cell ss:StyleID="TdC"><Data ss:Type="Number">{{ number_format((float) ($item->persentase_kuantitas ?? 0), 2) }}</Data></Cell>
    <Cell ss:StyleID="TdC"><Data ss:Type="String">{{ $item->kualitas !== null ? number_format((float) $item->kualitas, 2) : '-' }}</Data></Cell>
    <Cell ss:StyleID="Td"><Data ss:Type="String">{{ $item->keterangan ?? '' }}</Data></Cell>
   </Row>
   @endforeach
   <Row><Cell ss:MergeAcross="8" ss:StyleID="Group"><Data ss:Type="String">JUMLAH</Data></Cell></Row>
   <Row>
    <Cell ss:MergeAcross="5" ss:StyleID="Group"><Data ss:Type="String">RATA-RATA</Data></Cell>
    <Cell ss:StyleID="TdC"><Data ss:Type="Number">{{ $avgKuantitas }}</Data></Cell>
    <Cell ss:StyleID="TdC"><Data ss:Type="Number">{{ $avgKualitas }}</Data></Cell>
    <Cell ss:StyleID="Td"/>
   </Row>
   <Row>
    <Cell ss:MergeAcross="5" ss:StyleID="Group"><Data ss:Type="String">CAPAIAN KINERJA PEGAWAI</Data></Cell>
    <Cell ss:MergeAcross="1" ss:StyleID="TdC"><Data ss:Type="Number">{{ $nilaiCkp }}</Data></Cell>
    <Cell ss:StyleID="Td"/>
   </Row>
   <Row/><Row/>
   <Row><Cell ss:Index="2"><Data ss:Type="String">Pegawai yang Dinilai</Data></Cell><Cell ss:Index="8"><Data ss:Type="String">Pejabat Penilai</Data></Cell></Row>
   @if(!empty($verificationUrl))
   <Row><Cell ss:Index="8"><Data ss:Type="String">[QR VERIFIKASI DIGITAL: {{ $verificationUrl }}]</Data></Cell></Row>
   @else
   <Row/>
   @endif
   <Row/><Row/>
   <Row><Cell ss:Index="2" ss:StyleID="Bold"><Data ss:Type="String">{{ $pegawai->name }}</Data></Cell><Cell ss:Index="8" ss:StyleID="Bold"><Data ss:Type="String">{{ $kepala->name ?? '-' }}</Data></Cell></Row>
   <Row><Cell ss:Index="2"><Data ss:Type="String">NIP: {{ $pegawai->nip ?? '-' }}</Data></Cell><Cell ss:Index="8"><Data ss:Type="String">NIP: {{ $kepala->nip ?? '-' }}</Data></Cell></Row>
  </Table>
 </Worksheet>
</Workbook>

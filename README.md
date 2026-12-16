# Switch ports widget for Zabbix 7.0

A dashboard widget that displays switch interfaces as port cards with an RJ-45
icon, discovered interface label, operational status, and incoming/outgoing
traffic.

## Requirements

- Zabbix 7.0
- A monitored switch using the **Network Generic Device by SNMP** template (or
  another template that creates the same interface item keys):
  - `net.if.status[ifOperStatus.<ifIndex>]`
  - `net.if.in[ifInOctets.<ifIndex>]`
  - `net.if.out[ifOutOctets.<ifIndex>]`

Traffic is shown in bits per second when item units are `bps`.

## Install

1. Copy this module directory to `<zabbix frontend>/modules/switch_ports`.
2. In Zabbix, open **Administration → General → Modules** and scan the module
   directory.
3. Enable **Switch ports**.
4. Add the **Switch ports** widget to a dashboard.

On a host/template dashboard, the widget automatically uses that dashboard's
current host context. This allows one dashboard (opened for example from a
network map) to show the ports of whichever host was opened. On a regular
dashboard, select **Override host** in the widget settings.

# Switch ports widget for Zabbix 7.0

A dashboard widget that displays switch interfaces as port cards with an RJ-45
icon, discovered interface label, operational status, and incoming/outgoing
traffic.

## Requirements

- Zabbix 7.0
- A monitored switch with interface items whose keys end in a numeric port
  index inside square brackets, for example `custom.in[12]` or
  `net.if.in[ifInOctets.12]`.

## Configure item keys

In the widget settings, first select an **Item source host**. The item selectors
then show that host's items, including items inherited from its linked
templates. Select one or more reference items for each role: port description,
status, incoming traffic, outgoing traffic, and CRC. Items may come from
different templates as long as they belong to the selected host. The widget
matches their keys on the active host; the numeric port index is replaced
automatically. Leave a role empty if you do not need it. A status item should
return the standard `ifOperStatus` values from 1 to 7.

The **Item source host** is only used to populate the item selectors; it does
not change which host is displayed. The active host still comes from the
dashboard context or **Override host**.

The port description is shown on the card. Traffic and CRC values appear when
you hover over a port (or focus it with the keyboard). Traffic is shown in bits
per second when the selected item's units are `bps`.

The widget also displays the host name, its primary interface IP address, and
the latest value of the host item with key `sysDescr.0` (when available).
Each port's bottom-edge status bar uses green for Up, gray for Down, yellow
for transitional states, and gray when the status is unknown.
Card backgrounds and text adapt to the selected Zabbix theme, including dark
themes.

The layout shows up to 12 ports per row; narrower dashboard columns will fit
fewer.

## Port status

The status comes from the SNMP `ifOperStatus` value:

| State | Meaning | Indicator |
| --- | --- | --- |
| Up | Interface is operational | Green |
| Down | Interface is down | Gray |
| Testing | Interface is in testing mode | Yellow |
| Unknown | Status cannot be determined | Gray |
| Dormant | Interface is waiting for an external action | Yellow |
| Not present | Interface hardware is missing | Gray |
| Lower layer down | A lower-layer interface is down | Gray |
| No data | No recent status value is available | Gray |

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

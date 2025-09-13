<?php

namespace App\Enums;

enum TicketStatus:string {
  case SUBMITTED='submitted';
  case PROPOSED='proposed';
  case APPROVED='approved';
  case REJECTED='rejected';
  case IN_PROGRESS='in_progress';
  case RESOLVED='resolved';
  case CLOSED='closed';
}
